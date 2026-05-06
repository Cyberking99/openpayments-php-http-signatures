<?php

declare(strict_types=1);

namespace HttpMessageSignatures\StructuredField;

/**
 * Represents a Byte Sequence as defined in RFC 8941 Section 3.3.5.
 */
final class ByteSequence
{
    public function __construct(
        public readonly string $data
    ) {}
}
