<?php

declare(strict_types=1);

namespace HttpMessageSignatures\StructuredField;

/**
 * Parses Structured Field Values according to RFC 8941 Section 4.2.
 */
final class Parser
{
    private string $input;
    private int $position = 0;

    public function __construct(string $input)
    {
        $this->input = trim($input, " ");
    }

    /**
     * @return array<string, Item|InnerList>
     */
    public static function parseDictionary(string $input): array
    {
        return (new self($input))->doParseDictionary();
    }

    /**
     * @return array<string, Item|InnerList>
     */
    private function doParseDictionary(): array
    {
        $dictionary = [];
        while ($this->position < strlen($this->input)) {
            $this->consumeWhitespace();
            $key = $this->parseKey();
            
            $member = true;
            $this->consumeWhitespace();
            if ($this->position < strlen($this->input) && $this->input[$this->position] === '=') {
                $this->position++;
                $this->consumeWhitespace();
                $member = $this->parseMember();
            } else {
                $member = new Item(true, $this->parseParameters());
            }

            $dictionary[$key] = $member;
            
            $this->consumeWhitespace();
            if ($this->position < strlen($this->input)) {
                if ($this->input[$this->position] !== ',') {
                    throw new \RuntimeException("Expected comma at position " . $this->position);
                }
                $this->position++;
            }
        }
        return $dictionary;
    }

    private function parseKey(): string
    {
        if (!preg_match('/^[a-z*][a-z0-9._*-]*/', substr($this->input, $this->position), $matches)) {
            throw new \RuntimeException("Invalid key at position " . $this->position);
        }
        $key = $matches[0];
        $this->position += strlen($key);
        return $key;
    }

    private function parseMember(): Item|InnerList
    {
        if ($this->position < strlen($this->input) && $this->input[$this->position] === '(') {
            return $this->parseInnerList();
        }
        return $this->parseItem();
    }

    private function parseInnerList(): InnerList
    {
        $this->position++; // Consume '('
        $items = [];
        while ($this->position < strlen($this->input)) {
            $this->consumeWhitespace();
            if ($this->position < strlen($this->input) && $this->input[$this->position] === ')') {
                $this->position++;
                return new InnerList($items, $this->parseParameters());
            }
            $items[] = $this->parseItem();
            if ($this->position < strlen($this->input) && !in_array($this->input[$this->position], [' ', ')'])) {
                throw new \RuntimeException("Expected space or ')' at position " . $this->position);
            }
        }
        throw new \RuntimeException("Unclosed inner list");
    }

    private function parseItem(): Item
    {
        $value = $this->parseBareItem();
        return new Item($value, $this->parseParameters());
    }

    private function parseBareItem(): string|int|float|bool|Token|ByteSequence
    {
        if ($this->position >= strlen($this->input)) {
            throw new \RuntimeException("Unexpected end of input");
        }

        $char = $this->input[$this->position];

        if ($char === '"') {
            return $this->parseString();
        }
        if ($char === ':') {
            return $this->parseByteSequence();
        }
        if ($char === '?') {
            return $this->parseBoolean();
        }
        if (preg_match('/^[a-zA-Z*]/', $char)) {
            return $this->parseToken();
        }
        if ($char === '-' || is_numeric($char)) {
            return $this->parseNumber();
        }

        throw new \RuntimeException("Unexpected character '$char' at position " . $this->position);
    }

    /**
     * @return array<string, string|int|float|bool|Token|ByteSequence>
     */
    private function parseParameters(): array
    {
        $params = [];
        while ($this->position < strlen($this->input) && $this->input[$this->position] === ';') {
            $this->position++;
            $this->consumeWhitespace();
            $key = $this->parseKey();
            $value = true;
            if ($this->position < strlen($this->input) && $this->input[$this->position] === '=') {
                $this->position++;
                $value = $this->parseBareItem();
            }
            $params[$key] = $value;
        }
        return $params;
    }

    private function parseString(): string
    {
        $this->position++; // Consume '"'
        $value = '';
        while ($this->position < strlen($this->input)) {
            $char = $this->input[$this->position++];
            if ($char === '\\') {
                if ($this->position >= strlen($this->input)) {
                    throw new \RuntimeException("Incomplete escape sequence");
                }
                $value .= $this->input[$this->position++];
            } elseif ($char === '"') {
                return $value;
            } else {
                $value .= $char;
            }
        }
        throw new \RuntimeException("Unclosed string");
    }

    private function parseToken(): Token
    {
        if (preg_match('/^[a-zA-Z*][a-zA-Z0-9!#$%&\'*+\-.^_`|~:]*/', substr($this->input, $this->position), $matches)) {
            $token = $matches[0];
            $this->position += strlen($token);
            return new Token($token);
        }
        throw new \RuntimeException("Invalid token at position " . $this->position);
    }

    private function parseNumber(): int|float
    {
        if (preg_match('/^-?[0-9]+(\.[0-9]+)?/', substr($this->input, $this->position), $matches)) {
            $numberStr = $matches[0];
            $this->position += strlen($numberStr);
            return str_contains($numberStr, '.') ? (float)$numberStr : (int)$numberStr;
        }
        throw new \RuntimeException("Invalid number at position " . $this->position);
    }

    private function parseBoolean(): bool
    {
        $this->position++; // Consume '?'
        if ($this->position >= strlen($this->input)) {
            throw new \RuntimeException("Unexpected end of boolean");
        }
        $char = $this->input[$this->position++];
        if ($char === '1') return true;
        if ($char === '0') return false;
        throw new \RuntimeException("Invalid boolean character '$char'");
    }

    private function parseByteSequence(): ByteSequence
    {
        $this->position++; // Consume ':'
        $endPos = strpos($this->input, ':', $this->position);
        if ($endPos === false) {
            throw new \RuntimeException("Unclosed byte sequence");
        }
        $data = substr($this->input, $this->position, $endPos - $this->position);
        $this->position = $endPos + 1;
        return new ByteSequence(base64_decode($data));
    }

    private function consumeWhitespace(): void
    {
        while ($this->position < strlen($this->input) && $this->input[$this->position] === ' ') {
            $this->position++;
        }
    }
}
