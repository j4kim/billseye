<?php

namespace App\Filament\Forms\Components;

use Filament\Forms\Components\Field;

class TagPicker extends Field
{
    protected string $view = 'filament.forms.components.tag-picker';

    protected function setUp(): void
    {
        parent::setUp();

        $this->default([]);
    }
}
