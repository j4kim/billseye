@php
    $allTags = App\Models\Tag::all();
@endphp

<x-dynamic-component :component="$getFieldWrapperView()" :field="$field">
    <div x-data="{
        state: $wire.$entangle(@js($getStatePath())),
        allTags: @js($allTags)
    }" {{ $getExtraAttributeBag() }}>
        @foreach ($allTags as $tag)
            <x-filament::badge
                :color="$tag->colorName"
                x-show="!state.includes({{ $tag->id }})"
                x-on:click="state.push({{ $tag->id }})"
            >
                {{ $tag->value }}
            </x-filament::badge>
        @endforeach
        <hr>
        @foreach ($allTags as $tag)
            <x-filament::badge
                :color="$tag->colorName"
                x-show="state.includes({{ $tag->id }})"
                x-on:click="state = state.filter(id => id != {{ $tag->id }})"
            >
                {{ $tag->value }}
            </x-filament::badge>
        @endforeach
        <hr>
        <input x-model="state" />
    </div>
</x-dynamic-component>
