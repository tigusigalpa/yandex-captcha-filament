# Examples

## Standard authentication pages

Both Filament versions use the same panel plugin configuration. Enable routes with `login()`, `registration()`, `passwordReset()` for the link request, and `resetPassword()` for the new-password form. Each option can be omitted for a panel that does not need it. The [README](../README.md#protect-panel-authentication) shows registration in a panel provider.

## Filament 3

[Basic form](BasicFormExample.php) adds the field to a resource's create page. Use [the invisible example](InvisibleCaptchaExample.php) where the create page uses a native Livewire form submit.

The [login](LoginFormExample.php) and [registration](RegistrationFormExample.php) examples show custom auth pages. Register those classes using the panel's `login(Login::class)` or `registration(Register::class)` method. Add the field to custom password reset pages the same way, through `public function form(Form $form): Form`. Keep the parent form state path and submit action.

## Filament 5

[ContactForm](Filament5ContactForm.php) shows the `Schema` and `HasSchemas` interfaces. Put its Blade template at `resources/views/livewire/contact-form.blade.php`.

```blade
<form wire:submit="send">
    {{ $this->form }}
    <button type="submit">Send</button>
    @if (session()->has('sent'))
        <p>Request sent.</p>
    @endif
</form>
```

For a standalone layout, install Filament Forms and its layout assets according to Filament's standalone instructions. Include the Filament styles and scripts in your Blade layout and run `php artisan filament:assets`. [Filament 5 installation](https://filamentphp.com/docs/5.x/introduction/installation)

To customize a protected login page while preserving its MFA behavior, extend `Tigusigalpa\FilamentYandexCaptcha\Pages\Auth\Schema\Login`. In your `form(Schema $schema): Schema` override, retain the components returned by `parent::form($schema)`. Register your page using the panel's `login()` method and register the plugin on that panel with its login option omitted. Other custom auth pages can append `YandexCaptcha::make('captcha')` to the parent schema.

## Configure a widget

[Advanced form](AdvancedFormExample.php) and [named JavaScript callbacks](CustomCallbacksExample.php) illustrate field settings. A success callback handles a browser event. Keep the PHP verification enabled and avoid logging the callback's token.
