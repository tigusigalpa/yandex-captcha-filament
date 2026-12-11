<?php

declare(strict_types=1);

namespace Tigusigalpa\FilamentYandexCaptcha\Tests\Fixtures;

use Filament\Panel;
use Filament\PanelProvider as BaseProvider;
use Tigusigalpa\FilamentYandexCaptcha\FilamentYandexCaptchaPlugin;

class PanelProvider extends BaseProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('captcha')
            ->path('captcha')
            ->plugin(FilamentYandexCaptchaPlugin::make()->login()->registration()->passwordReset()->resetPassword());
    }
}
