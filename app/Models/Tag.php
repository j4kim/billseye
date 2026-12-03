<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Tag extends Model
{
    public function movements(): BelongsToMany
    {
        return $this->belongsToMany(Movement::class);
    }

    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class);
    }

    protected function colorName(): Attribute
    {
        return Attribute::make(
            fn() => $this->color ? 'color_' . str($this->value)->slug('_') : 'gray',
        );
    }
}
