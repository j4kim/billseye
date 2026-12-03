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
                <x-filament::badge
                    :color="$tag->colorName"
                    x-on:click="state.push({{ $tag->id }})"
                    x-bind:style="{
                        opacity: state.includes({{ $tag->id }}) ? 0.3 : 1,
                        pointerEvents: state.includes({{ $tag->id }}) ? 'none' : 'auto',
                    }"
                >
                    {{ $tag->value }}
                </x-filament::badge>
            @endforeach
        </div>
        <div style="margin: 16px 0 8px">Selected</div>
        <div style="display:flex; flex-wrap:wrap; gap:4px; min-height:24px">
            @foreach ($allTags as $tag)
                <x-filament::badge
                    x-show="state.includes({{ $tag->id }})"
                    :color="$tag->colorName"
                    x-on:click="state = state.filter(id => id != {{ $tag->id }})"
                >
                    {{ $tag->value }}
                </x-filament::badge>
            @endforeach
        </div>
    </div>
</x-dynamic-component>
