<?php

declare(strict_types=1);

namespace HttpMessageSignatures\StructuredField;

/**
 * Represents an Inner List as defined in RFC 8941 Section 3.1.1.
 */
final class InnerList
{
    /**
     * @param Item[] $items
     * @param array<string, string|int|float|bool|Token|ByteSequence> $parameters
     */
    public function __construct(
        public readonly array $items = [],
        public readonly array $parameters = []
    ) {}
}
