<x-filament-panels::page>
    @if ($record->pdf_path)
        <iframe
            wire:key="pdf-preview-{{ $pdfVersion }}"
            src="{{ route('invoices.pdf', ['invoice' => $record, 'v' => $pdfVersion]) }}"
            style="width: 100%; height: 600px; display:block"
        ></iframe>
    @else
        No PDF generated yet
    @endif
</x-filament-panels::page>
