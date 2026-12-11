<?php

declare(strict_types=1);

namespace Tigusigalpa\FilamentYandexCaptcha\Tests\Fixtures;

use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Livewire\Component;

class FormsFixture extends Component implements HasForms
{
    use InteractsWithForms;
    use FormBehaviour;

    public function form(Form $form): Form
    {
        return $form->components($this->fields())->statePath('data');
    }
}
