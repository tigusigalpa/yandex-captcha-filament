# Usage Examples

This directory contains practical examples of how to use Yandex SmartCaptcha with Filament v4.

## Examples Overview

### 1. BasicFormExample.php
Simple contact form with basic captcha integration.

**Features:**
- Basic form fields (name, email, message)
- Default captcha configuration
- Minimal setup

**Use Case:** Contact forms, feedback forms, simple submissions

---

### 2. AdvancedFormExample.php
Advanced feedback form with customized captcha.

**Features:**
- Sectioned form layout
- Custom language and theme
- Hide after validation
- JavaScript callbacks

**Use Case:** Complex forms, multi-section forms, custom styling

---

### 3. LoginFormExample.php
Custom login page with captcha protection.

**Features:**
- Extends Filament's base Login page
- Adds captcha to login form
- Security enhancement

**Use Case:** Protecting login forms from brute force attacks

**Setup:**
```php
// In your Panel provider (e.g., app/Providers/Filament/AdminPanelProvider.php)
use App\Filament\Pages\Auth\Login;

public function panel(Panel $panel): Panel
{
    return $panel
        // ... other configuration
        ->login(Login::class);
}
```

---

### 4. RegistrationFormExample.php
Custom registration page with captcha verification.

**Features:**
- Extends Filament's base Register page
- Adds captcha to registration form
- Prevents bot registrations

**Use Case:** User registration forms

**Setup:**
```php
// In your Panel provider
use App\Filament\Pages\Auth\Register;

public function panel(Panel $panel): Panel
{
    return $panel
        // ... other configuration
        ->registration(Register::class);
}
```

---

### 5. InvisibleCaptchaExample.php
Newsletter subscription with invisible captcha.

**Features:**
- Invisible captcha mode
- Automatic validation on submit
- Minimal UI impact

**Use Case:** Newsletter subscriptions, simple forms where visible captcha is intrusive

---

### 6. CustomCallbacksExample.php
Support ticket form with custom JavaScript callbacks.

**Features:**
- Success callback
- Error callback
- Network error callback
- Custom event handling

**Use Case:** Forms requiring custom JavaScript behavior on captcha events

**Required JavaScript:**
```html
<script>
    function onCaptchaSuccess(token) {
        console.log('Captcha verified!', token);
        // Your custom logic
    }
    
    function onCaptchaError() {
        console.error('Captcha failed!');
        // Your error handling
    }
    
    function onNetworkError() {
        console.error('Network error!');
        // Your network error handling
    }
</script>
```

---

## How to Use These Examples

1. **Copy the example** you want to use to your project
2. **Adjust the namespace** to match your project structure
3. **Modify the form fields** according to your needs
4. **Configure the captcha** with your keys in `.env`
5. **Test the form** to ensure captcha works correctly

## Common Configurations

### Basic Configuration
```php
YandexCaptcha::make('captcha')
    ->label('Verification')
    ->required()
```

### With Custom Keys
```php
YandexCaptcha::make('captcha')
    ->clientKey('your-client-key')
    ->secretKey('your-secret-key')
    ->required()
```

### With Language and Theme
```php
YandexCaptcha::make('captcha')
    ->language('ru')
    ->theme('dark')
    ->required()
```

### Invisible Mode
```php
YandexCaptcha::make('captcha')
    ->invisible()
    ->hideAfterValidation()
    ->required()
```

### With Callbacks
```php
YandexCaptcha::make('captcha')
    ->callback('onSuccess')
    ->errorCallback('onError')
    ->networkErrorCallback('onNetworkError')
    ->required()
```

### Test Mode (Development)
```php
YandexCaptcha::make('captcha')
    ->testMode('force_pass') // Always pass
    ->required()
```

## Tips

1. **Always use HTTPS** in production for security
2. **Configure allowed domains** in Yandex Cloud Console
3. **Enable logging** during development to debug issues
4. **Use test mode** during development to avoid captcha fatigue
5. **Consider invisible mode** for better UX on simple forms
6. **Add callbacks** for custom behavior and analytics

## Need Help?

- Check the main [README.md](../README.md) for detailed documentation
- Visit [Yandex SmartCaptcha Documentation](https://yandex.cloud/en/docs/smartcaptcha/)
- Open an issue on [GitHub](https://github.com/tigusigalpa/yandex-captcha-filament/issues)
