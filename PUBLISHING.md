# Publishing Guide for logzai-php

This guide will walk you through the steps to publish this PHP library on Packagist.

## Prerequisites

1. A GitHub account (or other Git hosting service)
2. A Packagist account (sign up at https://packagist.org/)
3. Git repository initialized and pushed to GitHub

## Before Publishing

### 1. Update composer.json

Make sure to update the following fields in `composer.json`:

- **authors**: Update email address and add other authors if needed
- **homepage**: Add your GitHub repository URL (optional)
- **support**: Add support information (optional)

```json
{
    "authors": [
        {
            "name": "Andrei Firoiu",
            "email": "your-actual-email@example.com"
        }
    ],
    "homepage": "https://github.com/yourusername/logzai-php",
    "support": {
        "issues": "https://github.com/yourusername/logzai-php/issues",
        "source": "https://github.com/yourusername/logzai-php"
    }
}
```

### 2. Initialize Git Repository

If you haven't already:

```bash
git init
git add .
git commit -m "Initial commit"
```

### 3. Create GitHub Repository

1. Go to https://github.com/new
2. Create a new repository named `logzai-php`
3. Push your code:

```bash
git remote add origin https://github.com/yourusername/logzai-php.git
git branch -M main
git push -u origin main
```

### 4. Create a Release Tag

Packagist requires at least one release tag:

```bash
git tag 1.0.0
git push origin 1.0.0
```

## Publishing to Packagist

### 1. Sign Up for Packagist

If you don't have an account:
- Go to https://packagist.org/
- Click "Sign Up" and create an account

### 2. Submit Your Package

1. Log in to Packagist
2. Click "Submit" in the top navigation
3. Enter your GitHub repository URL: `https://github.com/yourusername/logzai-php`
4. Click "Check"
5. If validation passes, click "Submit"

### 3. Set Up Auto-Update (Recommended)

To automatically update your package on Packagist when you push to GitHub:

#### Option A: Using GitHub Webhooks (Recommended)

1. Go to your package on Packagist
2. Click your username → "Your packages"
3. Click on your package name
4. Copy the webhook URL shown on the page
5. Go to your GitHub repository settings
6. Navigate to "Webhooks" → "Add webhook"
7. Paste the Packagist webhook URL
8. Set Content type to `application/json`
9. Select "Just the push event"
10. Click "Add webhook"

#### Option B: Using GitHub Service Hook

Packagist can also be notified via GitHub Service Hook. Follow the instructions on Packagist for your package.

## Versioning

This project follows [Semantic Versioning](https://semver.org/):

- **MAJOR** version for incompatible API changes
- **MINOR** version for added functionality in a backwards compatible manner
- **PATCH** version for backwards compatible bug fixes

### Creating New Releases

1. Update CHANGELOG.md with your changes
2. Commit your changes
3. Create and push a new tag:

```bash
git tag 1.0.1
git push origin 1.0.1
```

If you have webhooks set up, Packagist will automatically detect the new version.

## Package Name

The package name is currently set to `logzai/logzai-php` in composer.json.

Users will install it with:
```bash
composer require logzai/logzai-php
```

## Quality Checks

Before publishing, ensure all quality checks pass:

```bash
composer test      # Run tests
composer style     # Format code with Laravel Pint
composer phpstan   # Run static analysis
composer phpcs     # Check code style (optional)
```

## What's Included

This package now includes:

### Core Files
- ✅ **composer.json** - Complete package configuration
- ✅ **README.md** - Package documentation
- ✅ **LICENSE** - MIT license
- ✅ **.gitignore** - Git ignore rules for PHP projects

### Documentation
- ✅ **CHANGELOG.md** - Version history tracking
- ✅ **CONTRIBUTING.md** - Contribution guidelines
- ✅ **PUBLISHING.md** - This publishing guide

### Code Quality
- ✅ **phpunit.xml.dist** - PHPUnit configuration
- ✅ PSR-4 autoloading configured
- ✅ PSR-12 code style compliance with Laravel Pint
- ✅ PHPStan (max level) static analysis
- ✅ PHP CodeSniffer integration

### Example Code
- ✅ **src/Client.php** - Example client class
- ✅ **test/ClientTest.php** - Example test class

## Next Steps

1. **Update GitHub username** in README.md badges (replace `yourusername` with your actual GitHub username)
2. Replace the example `Client` class with your actual implementation
3. Add more classes and tests as needed
4. Update README.md with proper usage examples
5. Consider adding more documentation

## Continuous Integration

A GitHub Actions CI workflow is already configured at `.github/workflows/ci.yml`. It will automatically:

- ✅ Run tests on PHP 8.0, 8.1, 8.2, 8.3, and 8.4
- ✅ Run PHPStan static analysis
- ✅ Check code style with Laravel Pint and PHP_CodeSniffer
- ✅ Generate code coverage reports
- ✅ Run on every push and pull request to main/develop branches

The CI will run automatically once you push to GitHub!

## Support

If you encounter any issues during publishing, consult:
- Packagist documentation: https://packagist.org/about
- Composer documentation: https://getcomposer.org/doc/

