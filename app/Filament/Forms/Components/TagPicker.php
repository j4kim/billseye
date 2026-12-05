<?php

namespace App\Filament\Forms\Components;

use Closure;
use Filament\Forms\Components\Field;
use Illuminate\Support\Collection;

class TagPicker extends Field
{
    protected string $view = 'filament.forms.components.tag-picker';

    protected Collection | Closure $tags;
    protected string $selectedLabel = "Selected";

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

    public function selectedLabel(string $selectedLabel): static
    {
        $this->selectedLabel = $selectedLabel;

        return $this;
    }

    public function getSelectedLabel(): string
    {
        return $this->selectedLabel;
    }
}
