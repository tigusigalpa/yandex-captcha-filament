# Contributing to Filament Yandex Captcha

First off, thank you for considering contributing to Filament Yandex Captcha! It's people like you that make this package better for everyone.

## Code of Conduct

This project and everyone participating in it is governed by our Code of Conduct. By participating, you are expected to uphold this code.

## How Can I Contribute?

### Reporting Bugs

Before creating bug reports, please check the existing issues as you might find out that you don't need to create one. When you are creating a bug report, please include as many details as possible:

* **Use a clear and descriptive title** for the issue to identify the problem.
* **Describe the exact steps which reproduce the problem** in as many details as possible.
* **Provide specific examples to demonstrate the steps**.
* **Describe the behavior you observed after following the steps** and point out what exactly is the problem with that behavior.
* **Explain which behavior you expected to see instead and why.**
* **Include screenshots and animated GIFs** if possible.
* **Include your environment details**: PHP version, Laravel version, Filament version, etc.

### Suggesting Enhancements

Enhancement suggestions are tracked as GitHub issues. When creating an enhancement suggestion, please include:

* **Use a clear and descriptive title** for the issue to identify the suggestion.
* **Provide a step-by-step description of the suggested enhancement** in as many details as possible.
* **Provide specific examples to demonstrate the steps** or provide code samples.
* **Describe the current behavior** and **explain which behavior you expected to see instead** and why.
* **Explain why this enhancement would be useful** to most users.

### Pull Requests

* Fill in the required template
* Do not include issue numbers in the PR title
* Follow the PHP coding standards (PSR-12)
* Include thoughtfully-worded, well-structured tests
* Document new code
* End all files with a newline

## Development Setup

1. Fork the repository
2. Clone your fork:
```bash
git clone https://github.com/your-username/yandex-captcha-filament.git
cd yandex-captcha-filament
```

3. Install dependencies:
```bash
composer install
```

4. Create a branch:
```bash
git checkout -b feature/my-new-feature
```

5. Make your changes and commit:
```bash
git commit -am 'Add some feature'
```

6. Push to the branch:
```bash
git push origin feature/my-new-feature
```

7. Create a Pull Request

## Coding Standards

This project follows PSR-12 coding standards. Before submitting a pull request, please ensure your code follows these standards:

```bash
# Check coding standards
composer cs-check

# Fix coding standards automatically
composer cs-fix

# Run static analysis
composer phpstan
```

## Testing

Please ensure all tests pass before submitting a pull request:

```bash
composer test
```

## Documentation

If you're adding new features, please update the documentation:

* Update README.md
* Update README-ru.md (Russian version)
* Add examples in the `examples/` directory if applicable
* Update CHANGELOG.md

## Commit Messages

* Use the present tense ("Add feature" not "Added feature")
* Use the imperative mood ("Move cursor to..." not "Moves cursor to...")
* Limit the first line to 72 characters or less
* Reference issues and pull requests liberally after the first line

## Questions?

Feel free to open an issue with your question or contact the maintainer directly at sovletig@gmail.com.

## License

By contributing, you agree that your contributions will be licensed under the MIT License.
