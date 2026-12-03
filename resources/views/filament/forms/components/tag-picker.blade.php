<x-dynamic-component :component="$getFieldWrapperView()" :field="$field">
    <div>
        {{ $get('text') }}
    </div>
    <div>
        @foreach ($record->tags as $tag)
            <x-filament::badge :color="$tag->colorName">
                {{ $tag->value }}
            </x-filament::badge>
        @endforeach
    </div>
    <div x-data="{ state: $wire.$entangle(@js($getStatePath())) }" {{ $getExtraAttributeBag() }}>
        <input x-model="state" />
    </div>
</x-dynamic-component>
