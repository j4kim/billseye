<x-dynamic-component :component="$getFieldWrapperView()" :field="$field">
    <div x-data="{
        state: $wire.$entangle(@js($getStatePath())),
        allTags: @js($allTags())
    }" {{ $getExtraAttributeBag() }}>
        <div style="display:flex; gap:4px; flex-wrap:wrap;">
            <template x-for="tag in allTags">
                <div x-text="tag.value"></div>
            </template>
        </div>
        <input x-model="state" />
    </div>
</x-dynamic-component>
