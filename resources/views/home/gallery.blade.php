@php
    $pictures = array_map(fn ($key) => [
        'name' => "gallery/{$key}",
        'src' => (new \App\Support\Picture("gallery/{$key}"))->url(),
        'caption' => __("home.gallery.captions.{$key}"),
    ], config('site.gallery'));
@endphp

<section id="gallery" class="section" x-data="{ picture: {} }">
    <div class="wrap">
        <x-section-heading :title="__('home.gallery.title')" :intro="config('site.sample_pictures') ? __('home.gallery.sample_note') : null" />

        <dl class="mt-8 flex flex-wrap gap-x-12 gap-y-4">
            @foreach (__('home.gallery.facts') as $fact => $label)
                <div>
                    <dt class="small">{{ $label }}</dt>
                    <dd class="font-semibold">{{ $book[$fact] }}</dd>
                </div>
            @endforeach
        </dl>

        <ul class="-mx-4 mt-10 flex snap-x snap-mandatory scroll-px-4 gap-4 overflow-x-auto px-4 pb-4 md:mx-0 md:grid md:grid-cols-3 md:gap-8 md:overflow-visible md:px-0 md:pb-0">
            @foreach ($pictures as $picture)
                <li class="fade-in w-[68vw] max-w-72 shrink-0 snap-start md:w-auto md:max-w-none">
                    <button type="button" class="relative block w-full cursor-zoom-in overflow-hidden rounded-card border border-line focus-visible:-outline-offset-4" aria-label="{{ __('home.gallery.open', ['caption' => $picture['caption']]) }}"
                        x-on:click="picture = @js($picture); $refs.viewer.showModal()">
                        <x-picture :name="$picture['name']" sizes="(min-width: 78rem) 380px, (min-width: 48rem) 30vw, min(68vw, 288px)" />
                        @if (config('site.sample_pictures'))
                            <span class="small absolute start-3 bottom-3 rounded-full border border-line bg-white px-3">{{ __('home.gallery.sample') }}</span>
                        @endif
                    </button>
                    <p class="mt-3">{{ $picture['caption'] }}</p>
                </li>
            @endforeach
        </ul>
    </div>

    <dialog x-ref="viewer" x-on:click="$refs.viewer.close()" x-bind:aria-label="picture.caption" class="on-dark m-auto max-h-dvh max-w-full bg-transparent backdrop:bg-forest/95">
        <img x-bind:src="picture.src" x-bind:alt="picture.caption" class="max-h-[80dvh] w-auto max-w-[92vw] rounded-card">
        <button type="button" class="btn-secondary mx-auto mt-4 flex">{{ __('common.close') }}</button>
    </dialog>
</section>
