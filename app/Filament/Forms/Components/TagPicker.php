<?php

namespace App\Filament\Forms\Components;

use App\Models\Tag;
use Filament\Forms\Components\Field;

class TagPicker extends Field
{
    protected string $view = 'filament.forms.components.tag-picker';

    public function allTags()
    {
        return Tag::all();
    }
}
