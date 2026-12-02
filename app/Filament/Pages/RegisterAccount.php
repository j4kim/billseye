<?php

namespace App\Filament\Pages;

use App\Models\Account;
use Filament\Forms\Components\TextInput;
use Filament\Pages\Page;
use Filament\Pages\Tenancy\RegisterTenant;
use Filament\Schemas\Schema;

class RegisterAccount extends RegisterTenant
{
    public static function getLabel(): string
    {
        return 'Register account';
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name'),
                // ...
            ]);
    }

    protected function handleRegistration(array $data): Account
    {
        $account = Account::forceCreate($data);

        $account->users()->attach(auth()->user());

        return $account;
    }
}
