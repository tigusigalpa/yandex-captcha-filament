<?php

declare(strict_types=1);

namespace App\Livewire;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Illuminate\Contracts\View\View;
use Livewire\Component;
use Tigusigalpa\FilamentYandexCaptcha\Forms\Components\YandexCaptcha;

class ContactForm extends Component implements HasSchemas
{
    use InteractsWithSchemas;

    /** @var array<string, mixed>|null */
    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill();
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('email')->email()->required(),
                YandexCaptcha::make('captcha')->invisible(),
            ])
            ->statePath('data');
    }

    public function send(): void
    {
        $data = $this->form->getState();

        // Use the validated email here to send or save the contact request.
        // The CAPTCHA token has already been checked and removed from $data.
        session()->flash('sent', $data['email']);
        $this->form->fill();
    }

    public function render(): View
    {
        return view('livewire.contact-form');
    }
}
