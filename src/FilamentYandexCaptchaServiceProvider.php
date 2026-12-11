<?php

declare(strict_types=1);

namespace Tigusigalpa\FilamentYandexCaptcha;

use Filament\Support\Assets\AlpineComponent;
use Filament\Support\Facades\FilamentAsset;
use Illuminate\Support\ServiceProvider;

/**
 * Service provider for Filament Yandex Captcha plugin
 */
class FilamentYandexCaptchaServiceProvider extends ServiceProvider
{
    public const ASSET_PACKAGE = 'tigusigalpa/yandex-captcha-filament';

    /**
     * Register services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../config/yandex-captcha-filament.php',
            'yandex-captcha-filament'
        );
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Load views
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'yandex-captcha-filament');

        // Load translations
        $this->loadTranslationsFrom(__DIR__ . '/../resources/lang', 'yandex-captcha-filament');

        // Publish config
        $this->publishes([
            __DIR__ . '/../config/yandex-captcha-filament.php' => config_path('yandex-captcha-filament.php'),
        ], 'yandex-captcha-filament-config');

        // Publish views
        $this->publishes([
            __DIR__ . '/../resources/views' => resource_path('views/vendor/yandex-captcha-filament'),
        ], 'yandex-captcha-filament-views');

        // Publish translations
        $this->publishes([
            __DIR__ . '/../resources/lang' => lang_path('vendor/yandex-captcha-filament'),
        ], 'yandex-captcha-filament-translations');

        FilamentAsset::register([
            AlpineComponent::make('smart-captcha', __DIR__ . '/../resources/js/smart-captcha.js'),
        ], self::ASSET_PACKAGE);
    }
}
