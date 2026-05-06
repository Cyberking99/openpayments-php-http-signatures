<?php

declare(strict_types=1);

namespace HttpMessageSignatures\StructuredField;

/**
 * Serializes Structured Field Values according to RFC 8941 Section 4.1.
 */
final class Serializer
{
    public static function serializeItem(Item $item): string
    {
        return self::serializeBareItem($item->value) . self::serializeParameters($item->parameters);
    }

    public static function serializeBareItem(string|int|float|bool|Token|ByteSequence $value): string
    {
        if (is_int($value)) {
            return (string)$value;
        }

        if (is_float($value)) {
            return self::serializeDecimal($value);
        }

        if (is_string($value)) {
            return '"' . str_replace(['\\', '"'], ['\\\\', '\\"'], $value) . '"';
        }

        if (is_bool($value)) {
            return $value ? '?1' : '?0';
        }

        if ($value instanceof Token) {
            return $value->value;
        }

        return ':' . base64_encode($value->data) . ':';
    }

    private static function serializeDecimal(float $value): string
    {
        // RFC 8941 Section 4.1.5: 1 to 3 decimal places
        $rounded = round($value, 3, PHP_ROUND_HALF_UP);
        $result = (string)$rounded;
        if (!str_contains($result, '.')) {
            $result .= '.0';
        }
        return $result;
    }

    /**
     * @param array<string, string|int|float|bool|Token|ByteSequence> $parameters
     */
    public static function serializeParameters(array $parameters): string
    {
        $out = '';
        foreach ($parameters as $key => $value) {
            $out .= ';' . $key;
            if ($value !== true) {
                $out .= '=' . self::serializeBareItem($value);
            }
        }
        return $out;
    }

    /**
     * @param array<string, Item|InnerList> $members
     */
    public static function serializeDictionary(array $members): string
    {
        $parts = [];
        foreach ($members as $key => $value) {
            $parts[] = $key . ($value instanceof Item && $value->value === true && empty($value->parameters) 
                ? '' 
                : '=' . self::serializeMember($value));
        }
        return implode(', ', $parts);
    }

    private static function serializeMember(Item|InnerList $member): string
    {
        if ($member instanceof Item) {
            return self::serializeItem($member);
        }
        return self::serializeInnerList($member);
    }

    public static function serializeInnerList(InnerList $innerList): string
    {
        $out = '(';
        $items = [];
        foreach ($innerList->items as $item) {
            $items[] = self::serializeItem($item);
        }
        $out .= implode(' ', $items) . ')';
        $out .= self::serializeParameters($innerList->parameters);
        return $out;
    }
}
