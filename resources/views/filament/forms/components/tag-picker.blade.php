@php
    $allTags = App\Models\Tag::all();
@endphp

<x-dynamic-component :component="$getFieldWrapperView()" :field="$field">
    <div x-data="{
        state: $wire.$entangle(@js($getStatePath())),
        allTags: @js($allTags)
    }" {{ $getExtraAttributeBag() }}>
        <div style="display:flex; flex-wrap:wrap; gap:4px">
            @foreach ($allTags as $tag)
                <div x-show="!state.includes({{ $tag->id }})" style="flex-shrink:0">
                    <x-filament::badge :color="$tag->colorName" x-on:click="state.push({{ $tag->id }})">
                        {{ $tag->value }}
                    </x-filament::badge>
                </div>
            @endforeach
        </div>
        <div style="margin: 16px 0 8px">Selected</div>
        <div style="display:flex; flex-wrap:wrap; gap:4px">
            @foreach ($allTags as $tag)
                <div x-show="state.includes({{ $tag->id }})" style="flex-shrink:0">
                    <x-filament::badge :color="$tag->colorName"
                        x-on:click="state = state.filter(id => id != {{ $tag->id }})"
                    >
                        {{ $tag->value }}
                    </x-filament::badge>
                </div>
            @endforeach
        </div>
    </div>
</x-dynamic-component>
