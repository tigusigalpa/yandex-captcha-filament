<?php

declare(strict_types=1);

namespace Tigusigalpa\FilamentYandexCaptcha\Pages\Auth\Forms;

use Filament\Pages\Auth\PasswordReset\RequestPasswordReset as BaseRequestPasswordReset;
use Filament\Forms\Form;
use Tigusigalpa\FilamentYandexCaptcha\FilamentYandexCaptchaPlugin;

class RequestPasswordReset extends BaseRequestPasswordReset
{
    public function form(Form $form): Form
    {
        $form = parent::form($form);

        return $form->components([
            ...$form->getComponents(withHidden: true),
            FilamentYandexCaptchaPlugin::get()->captchaField(),
        ]);
    }
}
