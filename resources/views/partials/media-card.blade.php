@php
    $image = $image ?? null;
    $kicker = $kicker ?? null;
    $url = $url ?? null;
    $tag = $url ? 'a' : 'div';
    $imageSrc = $image ? (\Illuminate\Support\Str::startsWith($image, ['http://', 'https://', '//']) ? $image : asset($image)) : null;
@endphp

<{{ $tag }} @if ($url) href="{{ $url }}" @endif
    class="group relative block overflow-hidden rounded-2xl {{ $url ? 'cursor-pointer' : '' }}">
    @if (!empty($imageSrc))
        <img src="{{ $imageSrc }}" alt="{{ $title }}"
            class="w-full h-72 object-cover group-hover:scale-110 transition-transform duration-500" loading="lazy" />
    @else
        <div class="w-full h-72 bg-brand-light-bg flex items-center justify-center">
            <i class="fa-solid fa-image text-4xl text-brand-blue/30"></i>
        </div>
    @endif

    <div
        class="absolute inset-0 bg-linear-to-t from-black/80 via-black/20 to-transparent flex items-end p-6">
        <div>
            @if (!empty($kicker))
                <span class="text-brand-blue text-sm font-semibold">{{ $kicker }}</span>
            @endif
            <h3 class="text-xl font-bold text-white mt-1">{{ $title }}</h3>

            @if ($url)
                <div class="max-h-0 overflow-hidden transition-[max-height] duration-300 ease-out group-hover:max-h-10">
                    <span
                        class="flex items-center gap-2 pt-2 text-sm font-semibold text-white/90 opacity-0 transition-opacity duration-300 group-hover:opacity-100">
                        View details
                        <i class="fa-solid fa-arrow-right text-xs"></i>
                    </span>
                </div>
            @endif
        </div>
    </div>
</{{ $tag }}>
