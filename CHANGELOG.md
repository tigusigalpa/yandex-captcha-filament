# Changelog

All notable changes to `yandex-captcha-filament` will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.0.0] - 2024-11-29

### Added
- Initial release
- Filament v4 form field component for Yandex SmartCaptcha
- Automatic validation with `YandexCaptchaRule`
- Multi-language support (ru, en, be, kk, tt, uk, uz, tr)
- Theme support (light/dark)
- Invisible captcha mode
- Hide after validation option
- JavaScript callbacks support (success, error, network error)
- Test modes for development (prod, force_pass, force_fail)
- Comprehensive configuration options
- Service provider with auto-discovery
- Blade view component with Alpine.js integration
- English and Russian translations
- Detailed documentation (README.md, README-ru.md)
- Usage examples:
  - Basic form
  - Advanced form
  - Login form
  - Registration form
  - Invisible captcha
  - Custom callbacks
- Configuration file with environment variables
- PSR-12 compliant code
- MIT License

### Dependencies
- PHP ^8.1
- Laravel ^10.0|^11.0|^12.0
- Filament ^4.0
- tigusigalpa/yandex-smartcaptcha-php ^1.0

## [Unreleased]

### Planned
- Unit tests
- Integration tests
- Additional language translations
- More customization options
- Performance optimizations
