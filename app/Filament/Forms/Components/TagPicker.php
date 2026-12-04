<?php

namespace App\Filament\Forms\Components;

use Closure;
use Filament\Forms\Components\Field;
use Illuminate\Support\Collection;

class TagPicker extends Field
{
    protected string $view = 'filament.forms.components.tag-picker';

    public Collection | Closure $tags;

    protected function setUp(): void
    {
        parent::setUp();

        $this->default([]);
    }

    public function tags(Collection | Closure $tags): static
    {
        $this->tags = $tags;

        return $this;
    }

    public function getTags(): Collection
    {
        return $this->evaluate($this->tags);
    }
}
