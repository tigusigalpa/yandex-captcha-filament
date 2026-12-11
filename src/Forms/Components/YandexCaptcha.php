<?php

declare(strict_types=1);

namespace Tigusigalpa\FilamentYandexCaptcha\Forms\Components;

use Filament\Forms\Components\Field;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;
use Livewire\Component;
use Tigusigalpa\FilamentYandexCaptcha\Rules\YandexCaptchaRule;

/**
 * Yandex SmartCaptcha form field for Filament
 */
class YandexCaptcha extends Field
{
    protected string $view = 'yandex-captcha-filament::forms.components.yandex-captcha';

    protected ?string $clientKey = null;
    protected ?string $secretKey = null;
    protected string $language = 'en';
    protected bool $invisible = false;
    protected bool $hideAfterValidation = false;
    protected ?string $callbackFunction = null;
    protected ?string $errorCallbackFunction = null;
    protected ?string $networkErrorCallbackFunction = null;
    protected string $theme = 'light';
    protected string $testMode = 'prod';
    protected ?string $shieldPosition = null;
    protected bool $hideShield = false;

    protected function setUp(): void
    {
        parent::setUp();

        $clientKey = config('yandex-captcha-filament.client_key') ?? config('smartcaptcha.client_key');
        $secretKey = config('yandex-captcha-filament.secret_key') ?? config('smartcaptcha.secret_key');
        $language = config('yandex-captcha-filament.language', 'en');
        $theme = config('yandex-captcha-filament.theme', 'light');
        $testMode = config('yandex-captcha-filament.test_mode', 'prod');

        $this->clientKey = is_string($clientKey) ? $clientKey : null;
        $this->secretKey = is_string($secretKey) ? $secretKey : null;
        $this->language = is_string($language) ? $language : 'en';
        $this->theme = $theme === 'dark' ? 'dark' : 'light';
        $this->testMode = is_string($testMode) ? $testMode : 'prod';

        // getState() runs this hook after local validation and before save callbacks.
        // Reactive validateOnly() does not consume a one-time token.
        $this->default(null)
            ->required()
            ->validationMessages(['required' => trans_choice('yandex-captcha-filament::validation.required', 1)])
            ->label('')
            ->beforeStateDehydrated(fn () => $this->verifyCaptcha());
    }

    public function isRequired(): bool
    {
        return !$this->isDisabled() && parent::isRequired();
    }

    public function isDehydrated(): bool
    {
        // Filament 3's disabled() can change the configured dehydration condition.
        return false;
    }

    private function verifyCaptcha(): void
    {
        $token = $this->getState();

        if ($this->isDisabled() || (!$this->isRequired() && $token === null)) {
            return;
        }

        $failure = $this->clientKey === null || trim($this->clientKey) === ''
            ? 'yandex-captcha-filament::validation.config_error'
            : (new YandexCaptchaRule($this->getSecretKey()))->failureMessage($token);

        $this->resetToken($this->getLivewire());

        if ($failure !== null) {
            throw ValidationException::withMessages([$this->getStatePath() => __($failure)]);
        }
    }

    private function resetToken(object $livewire): void
    {
        $this->state(null);

        if ($livewire instanceof Component) {
            $livewire->dispatch('yandex-captcha-reset', path: $this->getStatePath())->self();
        }
    }

    /**
     * Set client key for captcha widget
     */
    public function clientKey(?string $clientKey): static
    {
        $this->clientKey = $clientKey;

        return $this;
    }

    /**
     * Get client key
     */
    public function getClientKey(): ?string
    {
        return $this->clientKey;
    }

    /**
     * Set secret key for validation
     */
    public function secretKey(#[\SensitiveParameter] ?string $secretKey): static
    {
        $this->secretKey = $secretKey;

        return $this;
    }

    /**
     * Get secret key
     */
    public function getSecretKey(): ?string
    {
        return $this->secretKey;
    }

    /**
     * Set widget language
     */
    public function language(string $language): static
    {
        $this->language = $language;

        return $this;
    }

    /**
     * Get widget language
     */
    public function getLanguage(): string
    {
        return $this->language;
    }

    /**
     * Enable invisible mode
     */
    public function invisible(bool $invisible = true): static
    {
        $this->invisible = $invisible;

        return $this;
    }

    /**
     * Check if invisible mode is enabled
     */
    public function isInvisible(): bool
    {
        return $this->invisible;
    }

    /**
     * Hide captcha after successful validation
     */
    public function hideAfterValidation(bool $hide = true): static
    {
        $this->hideAfterValidation = $hide;

        return $this;
    }

    /**
     * Check if should hide after validation
     */
    public function shouldHideAfterValidation(): bool
    {
        return $this->hideAfterValidation;
    }

    /**
     * Set callback function name for successful validation
     */
    public function callback(string $functionName): static
    {
        $this->callbackFunction = $functionName;

        return $this;
    }

    /**
     * Get callback function name
     */
    public function getCallback(): ?string
    {
        return $this->callbackFunction;
    }

    /**
     * Set error callback function name
     */
    public function errorCallback(string $functionName): static
    {
        $this->errorCallbackFunction = $functionName;

        return $this;
    }

    /**
     * Get error callback function name
     */
    public function getErrorCallback(): ?string
    {
        return $this->errorCallbackFunction;
    }

    /**
     * Set network error callback function name
     */
    public function networkErrorCallback(string $functionName): static
    {
        $this->networkErrorCallbackFunction = $functionName;

        return $this;
    }

    /**
     * Get network error callback function name
     */
    public function getNetworkErrorCallback(): ?string
    {
        return $this->networkErrorCallbackFunction;
    }

    /**
     * Set widget theme (light or dark)
     */
    public function theme(string $theme): static
    {
        $this->theme = $theme;

        return $this;
    }

    /**
     * Get widget theme
     */
    public function getTheme(): string
    {
        return $this->theme;
    }

    /**
     * Show a challenge each time in development.
     */
    public function testMode(bool|string $mode = true): static
    {
        $this->testMode = is_bool($mode) ? ($mode ? 'test' : 'prod') : $mode;

        return $this;
    }

    /**
     * Get test mode
     */
    public function getTestMode(): string
    {
        return $this->testMode;
    }

    public function shieldPosition(?string $position): static
    {
        if (
            $position !== null && !in_array($position, [
            'top-left', 'center-left', 'bottom-left', 'top-right', 'center-right', 'bottom-right',
            ], true)
        ) {
            throw new InvalidArgumentException('Invalid SmartCaptcha shield position.');
        }

        $this->shieldPosition = $position;

        return $this;
    }

    public function hideShield(bool $condition = true): static
    {
        $this->hideShield = $condition;

        return $this;
    }

    /** @return array<string, bool|string|null> */
    public function getWidgetOptions(): array
    {
        return [
            'sitekey' => $this->getClientKey(),
            'hl' => $this->getLanguage(),
            'invisible' => $this->isInvisible(),
            'test' => $this->getTestMode() === 'test' && !app()->environment('production'),
            'shieldPosition' => $this->shieldPosition,
            'hideShield' => $this->hideShield,
        ];
    }
}
