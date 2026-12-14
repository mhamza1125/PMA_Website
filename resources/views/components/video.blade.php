@props(['youtubeId', 'title'])

{{-- Only a thumbnail is loaded at first. The YouTube player comes in after a click. --}}
<figure x-data="{ playing: false }">
    <div class="relative aspect-video overflow-hidden rounded-lg bg-mat-900">
        @if ($youtubeId)
            <button type="button" x-show="! playing" x-on:click="playing = true" class="group absolute inset-0 size-full cursor-pointer"
                aria-label="{{ __('home.videos.play', ['title' => $title]) }}">
                <img src="https://i.ytimg.com/vi/{{ $youtubeId }}/hqdefault.jpg" alt="" width="480" height="360" loading="lazy" class="size-full object-cover">
                <span class="absolute inset-0 grid place-items-center">
                    <span class="grid size-16 place-items-center rounded-full bg-kapton-400 text-ink shadow-lg transition group-hover:scale-110">
                        <svg viewBox="0 0 24 24" class="ms-1 size-8" fill="currentColor" aria-hidden="true"><path d="M7 4.5v15l12-7.5z" /></svg>
                    </span>
                </span>
            </button>
            <template x-if="playing">
                <iframe src="https://www.youtube-nocookie.com/embed/{{ $youtubeId }}?autoplay=1&rel=0" title="{{ $title }}" class="absolute inset-0 size-full"
                    allow="autoplay; encrypted-media; picture-in-picture; fullscreen" allowfullscreen></iframe>
            </template>
        @else
            <p class="mat grid size-full place-items-center text-mat-100">{{ __('home.videos.soon') }}</p>
        @endif
    </div>
    <figcaption class="mt-2 font-semibold">{{ $title }}</figcaption>
</figure>
