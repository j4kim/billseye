<?php

namespace App\Filament\Resources\Invoices\Pages;

use App\Filament\Resources\Invoices\InvoiceResource;
use App\Models\Invoice;
use App\Tools\CommonInvoiceActions;
use BackedEnum;
use Exception;
use Filament\Actions\Action;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Filament\Schemas\Components\Callout;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Contracts\Support\Htmlable;
use Override;

class MailInvoice extends EditRecord
{
    use CommonInvoiceActions;

    protected static string $resource = InvoiceResource::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedEnvelope;

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Callout::make('Mail sent')
                    ->description(fn(Invoice $record) => "At " . $record->email_sent_at->format("d.m.Y H:i"))
                    ->visible(fn(Invoice $record) => $record->email_sent_at)
                    ->info()
                    ->columnSpanFull(),
                TextInput::make('email_subject')->required(),
                RichEditor::make('email_content')->required()->columnSpanFull(),
                TextEntry::make('account.email')->label("From"),
                TextEntry::make('customer.email')->label("To"),
                TextInput::make('email_cc')->email(),
                TextInput::make('email_bcc')->email(),
            ]);
    }

    public static function getNavigationLabel(): string
    {
        return 'Mail';
    }

    public function getTitle(): string | Htmlable
    {
        return $this->getNavigationLabel();
    }

    #[Override]
    public function getBreadcrumb(): string
    {
        return $this->getNavigationLabel();
    }

    public function getMainActions(): array
    {
        return [
            Action::make('send')
                ->icon(Heroicon::OutlinedPaperAirplane)
                ->action(function (Invoice $record) {
                    try {
                        $record->sendMail();
                        Notification::make()
                            ->title("Success")
                            ->body("Mail sent")
                            ->success()
                            ->send();
                    } catch (Exception $e) {
                        Notification::make()
                            ->title("Error")
                            ->body($e->getMessage())
                            ->danger()
                            ->send();
                    }
                }),
        ];
    }
}
