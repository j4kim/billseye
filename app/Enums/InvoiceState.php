<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;

enum InvoiceState: string implements HasColor
{
    case Creating = 'Creating';
    case Ready = 'Ready';
    case Sent = 'Sent';
    case Paid = 'Paid';

    public function getColor(): string | array | null
    {
        return match ($this) {
            self::Creating => 'gray',
            self::Ready => 'primary',
            self::Sent => 'info',
            self::Paid => 'success',
        };
    }
}
