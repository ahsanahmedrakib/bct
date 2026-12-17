@props([
    'categories' => [],
    'showAll' => true,
    'labelKey' => 'name',
    'valueKey' => 'id',
    'class' => 'mb-12 flex flex-wrap items-center justify-center gap-3',
])

{{-- Shared category filter buttons.
     Must be used inside an Alpine x-data scope that provides:
     - active: current selected value ('all' or a category value)
     - selectCategory(value): smooth-switches `active` (with filtering fade)
     Active button: navy like the footer (brand-dark-bg).
     Inactive buttons: secondary (red) border/text so they stay eye-catching. --}}
<div class="{{ $class }}">
    @if ($showAll)
        <button type="button" @click="selectCategory('all')"
            :class="String(active) === 'all' ? 'border-brand-dark-bg bg-brand-dark-bg text-white shadow-lg shadow-brand-dark-bg/40' :
                'border-brand-secondary bg-white text-brand-secondary hover:bg-brand-secondary hover:text-white'"
            class="rounded-none border-2 px-7 py-3 text-sm font-bold uppercase tracking-wider transition-all duration-300">All</button>
    @endif

    @foreach ($categories as $category)
        @php
            $value = $valueKey === 'name' ? $category->name : $category->id;
            $label = $category->{$labelKey} ?? $category->name ?? $category->title;
        @endphp
        <button type="button" @click="selectCategory('{{ $value }}')"
            :class="String(active) === '{{ $value }}' ? 'border-brand-dark-bg bg-brand-dark-bg text-white shadow-lg shadow-brand-dark-bg/40' :
                'border-brand-secondary bg-white text-brand-secondary hover:bg-brand-secondary hover:text-white'"
            class="rounded-none border-2 px-7 py-3 text-sm font-bold uppercase tracking-wider transition-all duration-300">{{ $label }}</button>
    @endforeach
</div>
