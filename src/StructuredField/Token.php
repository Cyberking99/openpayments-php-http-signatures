<?php

declare(strict_types=1);

namespace HttpMessageSignatures\StructuredField;

/**
 * Represents a Token as defined in RFC 8941 Section 3.3.4.
 */
final class Token
{
    public function __construct(
        public readonly string $value
    ) {
        if (!preg_match('/^[a-zA-Z*][a-zA-Z0-9!#$%&\'*+\-.^_`|~:]*$/', $value)) {
            throw new \InvalidArgumentException("Invalid Token value: $value");
        }
    }
}
