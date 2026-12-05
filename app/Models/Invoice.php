<?php

namespace App\Models;

use App\Enums\InvoiceState;
use App\Mail\InvoiceMail;
use App\Tools\PdfService;
use App\Tools\QrBillGenerator;
use Exception;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Sprain\SwissQrBill\Reference\RfCreditorReferenceGenerator;

class Invoice extends Model
{
    use HasFactory;

    protected static function booted(): void
    {
        static::addGlobalScope('tenant', function (Builder $builder) {
            if (App::runningInConsole()) return;
            $userAccountIds = DB::table('account_user')
                ->where('user_id', Auth::id())
                ->pluck('account_id');
            $builder->whereIn('account_id', $userAccountIds);
        });

        static::saving(function (Invoice $invoice) {
            if ($invoice->isDirty('subject')) {
                $invoice->email_subject = "Facture - " . $invoice->subject;
            }
        });

        static::created(function (Invoice $invoice) {
            $invoice->scor_ref = RfCreditorReferenceGenerator::generate($invoice->id);
            $invoice->save();
        });
    }

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'amount' => 'float',
            'state' => InvoiceState::class,
            'pdf_generated_at' => 'datetime',
            'email_sent_at' => 'datetime',
        ];
    }

    protected function formattedAmount(): Attribute
    {
        return Attribute::make(
            fn() => 'CHF ' . number_format($this->amount, 2, '.', ' '),
        );
    }

    protected function pdfFilename(): Attribute
    {
        return Attribute::make(
            fn() => $this->date->format('Y_m_d_')
                . __('invoice') . '_' . $this->id . '_'
                . Str::slug($this->account->name, '_') . '_'
                . Str::slug($this->customer?->name ?? '', '_')
                . '.pdf'
        );
    }

    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function invoiceItems(): HasMany
    {
        return $this->hasMany(InvoiceItem::class);
    }

    public function orderedInvoiceItems(): HasMany
    {
        return $this->invoiceItems()->orderBy('order', 'asc');
    }

    public function movements(): HasMany
    {
        return $this->hasMany(Movement::class);
    }

    public function computeTotal()
    {
        $this->amount = $this->invoiceItems->pluck('total')->sum();
        $this->save();
    }

    public function generatePDF()
    {
        $html = view('invoice.preview', ['invoice' => $this])->render();
        $pdf = PdfService::createPdf($html);
        $path = 'billseye/' . app()->environment() . '/invoices/' . $this->id . '.pdf';
        if (Storage::put($path, $pdf)) {
            $this->pdf_path = $path;
            $this->pdf_generated_at = now();
            $this->save();
        } else {
            abort(500, "Unable to store PDF file");
        }
    }

    public function generateQrBill(): string
    {
        return QrBillGenerator::generate([
            'creditor' => [
                'name' => $this->account->name,
                'street' => $this->account->street,
                'buildingNumber' => $this->account->building_number,
                'postalCode' => $this->account->postal_code,
                'city' => $this->account->city,
                'country' => $this->account->country,
            ],
            'debtor' => $this->customer ? [
                'name' => $this->customer->name,
                'street' => $this->customer->street,
                'buildingNumber' => $this->customer->building_number,
                'postalCode' => $this->customer->postal_code,
                'city' => $this->customer->city,
                'country' => $this->customer->country,
            ] : [],
            'iban' => $this->account->iban,
            'currency' => $this->currency,
            'amount' => $this->amount,
            'reference' => $this->id,
            'additional-information' => Str::replaceMatches('/\. .*/', '', $this->subject),
        ]);
    }

    public function sendMail()
    {
        if (!$this->pdf_path || !Storage::exists($this->pdf_path)) {
            throw new Exception("PDF missing");
        }
        if (!$this->customer?->email) {
            throw new Exception("Customer has no email address");
        }
        if (!$this->email_subject) {
            throw new Exception("No email subject");
        }
        if (!$this->email_content) {
            throw new Exception("No email content");
        }
        /** @var Account $account */
        $account = $this->account;
        $mailer = $account->configureMailer();

        $mailer->to($this->customer->email)
            ->cc($this->email_cc)
            ->bcc($this->email_bcc)
            ->send(new InvoiceMail($this));

        $this->email_sent_at = now();
        $this->state = InvoiceState::Sent;
        $this->save();
    }
}
