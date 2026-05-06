<?php

declare(strict_types=1);

namespace HttpMessageSignatures\StructuredField;

/**
 * Represents an Item as defined in RFC 8941 Section 3.3.
 */
final class Item
{
    /**
     * @param string|int|float|bool|Token|ByteSequence $value
     * @param array<string, string|int|float|bool|Token|ByteSequence> $parameters
     */
    public function __construct(
        public readonly string|int|float|bool|Token|ByteSequence $value,
        public readonly array $parameters = []
    ) {}
}
