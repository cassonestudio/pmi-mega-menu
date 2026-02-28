# Contributing to PMI Mega Menu

Thank you for your interest in contributing to PMI Mega Menu!

## Code of Conduct

By participating in this project, you are expected to uphold our [Code of Conduct](https://github.com/cassonestudio/pmi-mega-menu/blob/main/CODE_OF_CONDUCT.md). Please report unacceptable behavior to contato@cassonestudio.com.br.

## How Can I Contribute?

### Reporting Bugs

Before creating bug reports, please check the existing issues to avoid duplicates. When creating a bug report, include:

- A quick summary and background
- Steps to reproduce
- What you expected vs what happened
- Notes (possibly including why you think this might be happening)
- Relevant links

### Suggesting Features

Feature suggestions are tracked as GitHub issues. When suggesting a feature:

- Use a clear and descriptive title
- Explain the problem your feature would solve
- Describe the proposed solution
- Explain why this would be useful to most users

### Pull Requests

1. Fork the repo and create your branch from `main`
2. If you've added code that should be tested, add tests
3. If you've changed APIs, update the documentation
4. Ensure the test suite passes
5. Make sure your code lints
6. Submit a pull request

## Development Setup

### Prerequisites

- WordPress 6.0+
- PHP 7.4+
- Node.js (for building assets)

### Local Development

```bash
# Clone the repository
git clone https://github.com/cassonestudio/pmi-mega-menu.git
cd pmi-mega-menu

# Install dependencies (if using npm)
npm install
```

### Coding Standards

This plugin follows WordPress Coding Standards:

- [WordPress Coding Standards](https://developer.wordpress.org/coding-standards/wordpress-coding-standards/)
- [PHP Standards Recommendations](https://www.php-fig.org/psr/)

### Running Tests

To run the plugin tests (when available):

```bash
# Run PHPUnit tests
composer install
./vendor/bin/phpunit
```

### Linting

```bash
# PHP linting
composer phpcs

# JavaScript linting
npm run lint
```

## Style Guide

### PHP

- Use PSR-4 autoloading
- Follow WordPress PHP Naming Conventions
- Add PHPDoc comments to all functions
- Use strict types where appropriate

### JavaScript

- Use ES6+ features
- Follow existing code style
- Add JSDoc comments for functions

### CSS

- Use CSS custom properties
- Follow BEM naming convention where appropriate
- Keep selectors simple and specific

## Commit Messages

- Use clear, descriptive commit messages
- Reference issues and pull requests
- Use imperative mood ("Add feature" not "Added feature")

Example:
```
Add support for custom badge colors

- Add badge_color meta field
- Update menu fields UI
- Add CSS variable for badge color

Fixes #12
```

## Recognition

Contributors will be recognized in:
- CHANGELOG.md
- README.md contributors section
- GitHub releases

## Questions?

If you have any questions, feel free to open an issue or reach out to the maintainers.

---

<p align="center">
  Thank you for contributing! 🚀
</p>
