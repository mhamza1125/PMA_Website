@php
    [$width, $height] = config('site.gallery_size');
    $pictures = collect(config('site.gallery'))->map(fn ($picture) => [
        'src' => asset("images/gallery/{$picture['file']}"),
        'caption' => __('home.gallery.captions.'.$picture['key']),
    ]);
@endphp

<section id="gallery" class="bg-bench" x-data="{ picture: {} }">
    <div class="section">
        <x-section-heading :title="__('home.gallery.title')" />

        <ul class="-mx-4 mt-8 flex snap-x scroll-px-4 gap-4 overflow-x-auto px-4 pb-4 md:mx-0 md:grid md:grid-cols-3 md:gap-6 md:overflow-visible md:px-0 lg:grid-cols-6 lg:gap-4">
            @foreach ($pictures as $picture)
                <li class="w-52 shrink-0 snap-start md:w-auto">
                    <button type="button" class="block w-full cursor-zoom-in" aria-label="{{ __('home.gallery.open', ['caption' => $picture['caption']]) }}"
                        x-on:click="picture = @js($picture); $refs.viewer.showModal()">
                        <img src="{{ $picture['src'] }}" alt="" width="{{ $width }}" height="{{ $height }}" loading="lazy" decoding="async" class="h-auto w-full rounded shadow-md">
                    </button>
                    <p class="mt-2 text-center text-sm">{{ $picture['caption'] }}</p>
                </li>
            @endforeach
        </ul>
    </div>

    <dialog x-ref="viewer" x-on:click="$refs.viewer.close()" x-bind:aria-label="picture.caption" class="m-auto max-h-dvh max-w-full bg-transparent backdrop:bg-black/85">
        <img x-bind:src="picture.src" x-bind:alt="picture.caption" class="max-h-[85dvh] w-auto max-w-[92vw] rounded">
        <button type="button" class="btn-secondary mx-auto mt-3 flex">{{ __('common.close') }}</button>
    </dialog>
</section>
