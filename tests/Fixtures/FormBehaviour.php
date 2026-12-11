<?php

declare(strict_types=1);

namespace Tigusigalpa\FilamentYandexCaptcha\Tests\Fixtures;

use Filament\Forms\Components\TextInput;
use Illuminate\Contracts\View\View;
use Tigusigalpa\FilamentYandexCaptcha\Forms\Components\YandexCaptcha;

trait FormBehaviour
{
    public ?array $data = [];
    public ?array $saved = null;
    public bool $showCaptcha = true;
    public bool $disableCaptcha = false;

    public function mount(): void
    {
        $this->form->fill();
    }

    public function checkTitle(): void
    {
        $this->validateOnly('data.title');
    }

    public function save(): void
    {
        $this->saved = $this->form->getState();
    }

    private function fields(): array
    {
        return [
            TextInput::make('title')->required(),
            YandexCaptcha::make('captcha')
                ->visible(fn (): bool => $this->showCaptcha)
                ->disabled(fn (): bool => $this->disableCaptcha),
        ];
    }

    public function render(): View
    {
        return view('captcha-tests::form');
    }
}
