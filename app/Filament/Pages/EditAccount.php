<?php

namespace App\Filament\Pages;

use App\Models\Account;
use App\Tools\Ui;
use Filament\Forms\Components\TextInput;
use Filament\Pages\Tenancy\EditTenantProfile;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Schema;

class EditAccount extends EditTenantProfile
{
    public static function getLabel(): string
    {
        return 'Account settings';
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Ui::addressFieldset(),
                TextInput::make('iban'),
                Fieldset::make('SMTP config')->schema([
                    TextInput::make('smtp_config.host')
                        ->default(config('mail.mailers.smtp.host')),
                    TextInput::make('smtp_config.port')
                        ->default(config('mail.mailers.smtp.port')),
                    TextInput::make('smtp_config.password')
                        ->password()
                        ->revealable(),
                ])->columns(3),
            ]);
    }

    protected function handleRegistration(array $data): Account
    {
        $account = Account::forceCreate($data);

        $account->users()->attach(auth()->user());

        return $account;
    }
}
