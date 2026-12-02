<x-filament-panels::page>
    @if ($record->pdf_path)
        <iframe
            wire:key="pdf-{{ $record->pdf_generated_at->getTimestamp() }}"
            src="{{ route('invoices.pdf', ['invoice' => $record, 'v' => $record->pdf_generated_at->getTimestamp()]) }}"
            style="width: 100%; height: 600px; display:block"
        ></iframe>
    @else
        No PDF generated yet
    @endif
</x-filament-panels::page>
