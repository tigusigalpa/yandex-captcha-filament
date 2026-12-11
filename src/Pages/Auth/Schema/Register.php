<?php

declare(strict_types=1);

namespace Tigusigalpa\FilamentYandexCaptcha\Pages\Auth\Schema;

use Filament\Auth\Pages\Register as BaseRegister;
use Filament\Schemas\Schema;
use Tigusigalpa\FilamentYandexCaptcha\FilamentYandexCaptchaPlugin;

class Register extends BaseRegister
{
    public function form(Schema $form): Schema
    {
        $form = parent::form($form);

        return $form->components([
            ...$form->getComponents(withHidden: true),
            FilamentYandexCaptchaPlugin::get()->captchaField(),
        ]);
    }
}
