@php
    $pictures = array_map(fn ($key) => [
        'name' => "gallery/{$key}",
        'src' => (new \App\Support\Picture("gallery/{$key}"))->url(),
        'caption' => __("home.gallery.captions.{$key}"),
    ], config('site.gallery'));
@endphp

<section id="gallery" class="section" x-data="{ picture: {} }">
    <div class="wrap">
        <div class="flex flex-wrap items-end justify-between gap-x-12 gap-y-6">
            <x-section-heading :title="__('home.gallery.title')" :intro="config('site.sample_pictures') ? __('home.gallery.sample_note') : null" />
            <dl class="flex flex-wrap gap-x-10 gap-y-3">
                @foreach (__('home.gallery.facts') as $fact => $label)
                    <div>
                        <dt class="small">{{ $label }}</dt>
                        <dd class="font-semibold">{{ $book[$fact] }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>

        <x-slider :label="__('home.gallery.title')" class="mt-10 lg:mt-14">
            @foreach ($pictures as $picture)
                <li class="w-[56vw] max-w-60 shrink-0 snap-start md:w-[calc((100%-4.5rem)/4)] md:max-w-none lg:w-[calc((100%-6rem)/5)]">
                    <button type="button" class="relative block w-full cursor-zoom-in overflow-hidden rounded-card border border-line focus-visible:-outline-offset-4" aria-label="{{ __('home.gallery.open', ['caption' => $picture['caption']]) }}"
                        x-on:click="picture = @js($picture); $refs.viewer.showModal()">
                        <x-picture :name="$picture['name']" sizes="(min-width: 78rem) 230px, (min-width: 64rem) 18vw, (min-width: 48rem) 23vw, min(56vw, 240px)" />
                        @if (config('site.sample_pictures'))
                            <span class="small absolute start-3 bottom-3 rounded-full border border-line bg-white px-3">{{ __('home.gallery.sample') }}</span>
                        @endif
                    </button>
                    <p class="small mt-3">{{ $picture['caption'] }}</p>
                </li>
            @endforeach
        </x-slider>
    </div>

    <dialog x-ref="viewer" x-on:click="$refs.viewer.close()" x-bind:aria-label="picture.caption" class="on-dark m-auto max-h-dvh max-w-full bg-transparent backdrop:bg-forest/95">
        <img x-bind:src="picture.src" x-bind:alt="picture.caption" class="max-h-[80dvh] w-auto max-w-[92vw] rounded-card">
        <button type="button" class="btn-secondary mx-auto mt-4 flex">{{ __('common.close') }}</button>
    </dialog>
</section>
