<x-filament-panels::page>
    <div>
        <iframe
            wire:key="pdf-preview-{{ $pdfVersion }}"
            src="{{ route('invoices.pdf', ['invoice' => $record, 'v' => $pdfVersion]) }}"
            style="width: 100%; height: 600px; display:block"
        ></iframe>
    </div>
    <p>
        <a href="{{ route('invoices.pdf', ['invoice' => $record, 'v' => $pdfVersion]) }}" target="_blank">Ouvrir dans un nouvel onglet</a>
    </p>
</x-filament-panels::page>
