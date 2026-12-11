# Changelog

All notable changes to `yandex-captcha-filament` will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

- Add compatibility paths for Filament 3 and 5, alongside the Filament 4 field API.
- Add opt-in protection for standard panel login, registration and password reset pages.
- Verify CAPTCHA tokens at submission and exclude them from form output.
- Use the SmartCaptcha PHP SDK 2.x validator and add expected-host checks.
- Load and clean up widgets on demand, with native Livewire form support for invisible mode.
- Add PHP and browser regression tests and a version matrix workflow.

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
