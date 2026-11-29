<?php

namespace App\Filament\Pages;

use App\Models\Account;
use Filament\Forms\Components\TextInput;
use Filament\Pages\Page;
use Filament\Pages\Tenancy\EditTenantProfile;
use Filament\Pages\Tenancy\RegisterTenant;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class EditAccount extends EditTenantProfile
{
    public static function getLabel(): string
    {
        return 'Account profile';
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Fieldset::make('Address')->schema([
                    TextInput::make('name')->required()->columnSpan(6),
                    TextInput::make('email')->email()->columnSpan(6),
                    TextInput::make('street')->columnSpan(4),
                    TextInput::make('building_number')->columnSpan(2),
                    TextInput::make('city')->columnSpan(4),
                    TextInput::make('country')->columnSpan(2),
                ])->columns(12),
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
