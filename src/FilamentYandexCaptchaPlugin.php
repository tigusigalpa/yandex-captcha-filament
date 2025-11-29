<?php

declare(strict_types=1);

namespace Tigusigalpa\FilamentYandexCaptcha;

use Filament\Contracts\Plugin;
use Filament\Panel;

/**
 * Filament plugin for Yandex SmartCaptcha integration
 */
class FilamentYandexCaptchaPlugin implements Plugin
{
    public function getId(): string
    {
        return 'yandex-captcha';
    }

    public function register(Panel $panel): void
    {
        //
    }

    public function boot(Panel $panel): void
    {
        //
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
}
