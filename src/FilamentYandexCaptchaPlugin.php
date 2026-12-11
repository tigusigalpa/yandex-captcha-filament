<?php

declare(strict_types=1);

namespace Tigusigalpa\FilamentYandexCaptcha;

use Filament\Contracts\Plugin;
use Filament\Panel;
use LogicException;
use Tigusigalpa\FilamentYandexCaptcha\Forms\Components\YandexCaptcha;

/**
 * Filament plugin for Yandex SmartCaptcha integration
 */
class FilamentYandexCaptchaPlugin implements Plugin
{
    private bool $protectLogin = false;
    private bool $protectRegistration = false;
    private bool $protectPasswordReset = false;
    private bool $protectResetPassword = false;
    private bool $invisible = false;

    public function login(bool $condition = true): static
    {
        $this->protectLogin = $condition;

        return $this;
    }

    public function registration(bool $condition = true): static
    {
        $this->protectRegistration = $condition;

        return $this;
    }

    public function passwordReset(bool $condition = true): static
    {
        $this->protectPasswordReset = $condition;

        return $this;
    }

    public function resetPassword(bool $condition = true): static
    {
        $this->protectResetPassword = $condition;

        return $this;
    }

    public function invisible(bool $condition = true): static
    {
        $this->invisible = $condition;

        return $this;
    }

    public function captchaField(string $name = 'yandexCaptcha'): YandexCaptcha
    {
        return YandexCaptcha::make($name)->invisible($this->invisible)->columnSpanFull();
    }

    public function getId(): string
    {
        return 'yandex-captcha';
    }

    public function register(Panel $panel): void
    {
        $schemaAuth = class_exists('Filament\\Auth\\Pages\\Login');
        $upstream = $schemaAuth ? 'Filament\\Auth\\Pages\\' : 'Filament\\Pages\\Auth\\';
        $pages = __NAMESPACE__ . '\\Pages\\Auth\\' . ($schemaAuth ? 'Schema\\' : 'Forms\\');

        if ($this->protectLogin) {
            $this->assertStandardPage($panel->getLoginRouteAction(), $upstream . 'Login', 'login');
            $panel->login($pages . 'Login');
        }

        if ($this->protectRegistration) {
            $this->assertStandardPage($panel->getRegistrationRouteAction(), $upstream . 'Register', 'registration');
            $panel->registration($pages . 'Register');
        }

        if ($this->protectPasswordReset || $this->protectResetPassword) {
            $request = $panel->getRequestPasswordResetRouteAction();
            $reset = $panel->getResetPasswordRouteAction();
            $defaultRequest = $upstream . 'PasswordReset\\RequestPasswordReset';
            $defaultReset = $upstream . 'PasswordReset\\ResetPassword';

            if ($this->protectPasswordReset) {
                $this->assertStandardPage($request, $defaultRequest, 'password reset request');
                $request = $pages . 'RequestPasswordReset';
            }

            if ($this->protectResetPassword) {
                $this->assertStandardPage($reset, $defaultReset, 'password reset');
                $reset = $pages . 'ResetPassword';
            }

            $panel->passwordReset($request ?? $defaultRequest, $reset ?? $defaultReset);
        }
    }

    public function boot(Panel $panel): void
    {
    }

    public static function make(): static
    {
        return app(static::class);
    }

    public static function get(): static
    {
        /** @var static $plugin */
        $plugin = filament(app(static::class)->getId());

        return $plugin;
    }

    /** @param string|\Closure|array<array-key, mixed>|null $current */
    private function assertStandardPage(string|\Closure|array|null $current, string $default, string $page): void
    {
        if ($current !== null && $current !== $default) {
            throw new LogicException(
                "The panel already defines a custom {$page} page. Add YandexCaptcha to that page's form.",
            );
        }
    }
}
