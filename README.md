# LogzAI PHP Client

[![CI](https://github.com/yourusername/logzai-php/actions/workflows/ci.yml/badge.svg)](https://github.com/yourusername/logzai-php/actions/workflows/ci.yml)
[![Latest Stable Version](https://poser.pugx.org/logzai/logzai-php/v/stable)](https://packagist.org/packages/logzai/logzai-php)
[![License](https://poser.pugx.org/logzai/logzai-php/license)](https://packagist.org/packages/logzai/logzai-php)

A PHP client library for LogzAI.

## Installation

You can install the package via Composer:

```bash
composer require logzai/logzai-php
```

## Requirements

- PHP 8.0 or higher
- JSON extension
- cURL extension

## Usage

```php
<?php

require_once __DIR__ . '/vendor/autoload.php';

use LogzAI\Client;

// Initialize the client
$client = new Client('your-api-key');

// Example usage
// Add your usage examples here
```

## Development

### Testing

Run the test suite:

```bash
composer test
```

### Code Quality

Run static analysis with PHPStan:

```bash
composer phpstan
```

Format code with Laravel Pint:

```bash
composer style
```

Check code style with PHP_CodeSniffer:

```bash
composer phpcs
```

Auto-fix code style issues:

```bash
composer phpcbf
```

## Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

## License

The MIT License (MIT). Please see [License File](LICENSE) for more information.

## Credits

- [Andrei Firoiu](https://github.com/yourusername)
- [All Contributors](../../contributors)

## Support

If you discover any security-related issues, please email andrei.firoiu@gmail.com instead of using the issue tracker.

