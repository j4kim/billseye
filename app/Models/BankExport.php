<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BankExport extends Model
{
    public function movements(): HasMany
    {
        return $this->hasMany(Movement::class);
    }
}
