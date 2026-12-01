<x-filament-panels::page>
    <div>
        <iframe src="{{ route('invoices.pdf', $record) }}" style="width: 100%; height: 600px; display:block"></iframe>
    </div>
    <p>
        <a href="{{ route('invoices.pdf', $record) }}" target="_blank">Ouvrir dans un nouvel onglet</a>
    </p>
</x-filament-panels::page>
