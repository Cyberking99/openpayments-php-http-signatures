# Open Payments: HTTP Message Signatures for PHP

[![Tests](https://github.com/Cyberking99/openpayments-php-http-signatures/actions/workflows/tests.yml/badge.svg)](https://github.com/Cyberking99/openpayments-php-http-signatures/actions)
[![PHP Version](https://img.shields.io/badge/php-%5E8.1-777bb4.svg)](https://www.php.net/)
[![License](https://img.shields.io/badge/license-Apache--2.0-blue.svg)](LICENSE)

A professional, spec-compliant PHP implementation of **RFC 9421 (HTTP Message Signatures)** and **RFC 8941 (Structured Field Values for HTTP)**.

This library is being developed as part of the [Interledger Foundation's SDK Grant Program](https://interledger.org/grant/open-payments-sdk) to improve the developer experience of integrating Open Payments.

## Features

- [ ] Full support for **RFC 9421** (HTTP Message Signatures).
- [ ] Implementation of **RFC 8941** (Structured Field Values) for dictionary and list headers.
- [ ] Support for mandatory algorithms: `hmac-sha256`, `rsa-pss-sha256`, and `ecdsa-p256-sha256`.
- [ ] Support for Derived Components (`@method`, `@path`, `@authority`, etc.).
- [ ] Zero external production dependencies (optional PSR-7 support).

## Installation

```bash
composer require cyberking99/openpayments-http-message-signatures
```

## Usage

*(Coming soon - Currently in Phase 1 of development)*

## Standards

This project adheres to the following standards:
- **PSR-12/PER:** Coding Style.
- **PHPStan:** Static Analysis (Level 9).
- **PHPUnit:** 100% Code Coverage goal.

## License

This project is licensed under the Apache License 2.0 - see the [LICENSE](LICENSE) file for details.
