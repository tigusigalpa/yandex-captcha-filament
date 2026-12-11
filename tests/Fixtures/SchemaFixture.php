<?php

declare(strict_types=1);

namespace Tigusigalpa\FilamentYandexCaptcha\Tests\Fixtures;

use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Livewire\Component;

class SchemaFixture extends Component implements HasSchemas
{
    use InteractsWithSchemas;
    use FormBehaviour;

    public function form(Schema $form): Schema
    {
        return $form->components($this->fields())->statePath('data');
    }
}
