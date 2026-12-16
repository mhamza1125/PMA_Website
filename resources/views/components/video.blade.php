@props(['youtubeId', 'title'])

{{-- Only a thumbnail is loaded at first. The YouTube player comes in after a click. --}}
<figure class="fade-in" x-data="{ playing: false }">
    <div class="on-dark relative aspect-video overflow-hidden rounded-card bg-forest">
        @if ($youtubeId)
            <button type="button" x-show="! playing" x-on:click="playing = true" class="group absolute inset-0 size-full cursor-pointer focus-visible:-outline-offset-4"
                aria-label="{{ __('home.videos.play', ['title' => $title]) }}">
                <img src="https://i.ytimg.com/vi/{{ $youtubeId }}/hqdefault.jpg" alt="" width="480" height="360" loading="lazy" class="size-full object-cover">
                <span class="absolute inset-0 grid place-items-center">
                    <span class="grid size-16 place-items-center rounded-full bg-white text-forest transition-transform group-hover:scale-105">
                        <svg viewBox="0 0 24 24" class="size-8 translate-x-0.5" fill="currentColor" aria-hidden="true"><path d="M7 4.5v15l12-7.5z" /></svg>
                    </span>
                </span>
            </button>
            <template x-if="playing">
                <iframe src="https://www.youtube-nocookie.com/embed/{{ $youtubeId }}?autoplay=1&rel=0" title="{{ $title }}" class="absolute inset-0 size-full"
                    allow="autoplay; encrypted-media; picture-in-picture; fullscreen" allowfullscreen></iframe>
            </template>
        @else
            <div class="grid size-full place-content-center justify-items-center gap-3 text-white">
                <span class="grid size-16 place-items-center rounded-full border-2 border-white" aria-hidden="true">
                    <svg viewBox="0 0 24 24" class="size-8 translate-x-0.5" fill="currentColor"><path d="M7 4.5v15l12-7.5z" /></svg>
                </span>
                <p>{{ __('home.videos.soon') }}</p>
            </div>
        @endif
    </div>
    <figcaption class="mt-3 font-semibold">{{ $title }}</figcaption>
</figure>
