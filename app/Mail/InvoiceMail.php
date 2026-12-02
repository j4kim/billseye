<?php

namespace App\Mail;

use App\Models\Invoice;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InvoiceMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $text;

    /**
     * Create a new message instance.
     */
    public function __construct(
        public Invoice $invoice
    ) {
        $this->text = $this->getText();
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address($this->invoice->account->email, $this->invoice->account->name),
            subject: $this->invoice->email_subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'mail.invoice',
            text: 'mail.invoice-text',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [
            Attachment::fromStorage($this->invoice->pdf_path)
                ->as($this->invoice->pdfFilename)
                ->withMime('application/pdf'),
        ];
    }

    public function getText(): string
    {
        // Les liens : "texte (url)" pour ne pas perdre l'URL
        $html = preg_replace(
            '#<a\s[^>]*href=["\']([^"\']+)["\'][^>]*>(.*?)</a>#is',
            '$2 ($1)',
            $this->invoice->email_content
        );

        // Sauts de ligne pour les blocs et les <br>
        $html = preg_replace('#</p>|<br\s*/?>|</li>|</h[1-6]>#i', "\n", $html);

        $text = html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        // Réduit les lignes vides multiples
        return trim(preg_replace("/\n{3,}/", "\n\n", $text));
    }
}
