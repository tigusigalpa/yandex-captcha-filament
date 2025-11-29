<?php

declare(strict_types=1);

namespace Tigusigalpa\FilamentYandexCaptcha\Forms\Components;

use Filament\Forms\Components\Field;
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

    protected function setUp(): void
    {
        parent::setUp();

        $this->clientKey = config('yandex-captcha-filament.client_key');
        $this->secretKey = config('yandex-captcha-filament.secret_key');
        $this->language = config('yandex-captcha-filament.language', 'en');
        $this->theme = config('yandex-captcha-filament.theme', 'light');

        // Add validation rule automatically
        $this->rule(function () {
            return new YandexCaptchaRule($this->getSecretKey());
        });

        // Set default state to null
        $this->default(null);

        // Make it required by default
        $this->required();

        // Hide label by default
        $this->label('');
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
    public function secretKey(?string $secretKey): static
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
     * Set test mode (prod, force_pass, force_fail)
     */
    public function testMode(string $mode): static
    {
        $this->testMode = $mode;

        return $this;
    }

    /**
     * Get test mode
     */
    public function getTestMode(): string
    {
        return $this->testMode;
    }
}
