@php
    $thumbIcons = ['tools', 'screen', 'multimeter'];
@endphp

<section id="videos" class="home-section" aria-labelledby="videos-title">
    <div class="shell">
        <h2 id="videos-title" class="section-title">{{ __('home.videos.title') }}</h2>
        <ul class="video-list">
            @foreach (config('site.videos') as $video)
                @php($title = __("home.videos.titles.{$video['key']}"))
                <li class="video" x-data="{ playing: false }">
                    {{-- Only a picture at first. The YouTube player loads after a tap. --}}
                    <div class="video-thumb">
                        <x-topic-icon :name="$thumbIcons[$loop->index % count($thumbIcons)]" class="video-icon" />
                        @if ($video['youtube_id'])
                            <button type="button" class="video-play" x-show="! playing" x-on:click="playing = true" aria-label="{{ __('home.videos.play', ['title' => $title]) }}">
                                <span class="play-circle"><svg viewBox="0 0 26 29" width="26" height="29" aria-hidden="true" focusable="false"><path d="M0 0l26 14.5L0 29z" fill="currentColor" /></svg></span>
                            </button>
                            <template x-if="playing">
                                <iframe src="https://www.youtube-nocookie.com/embed/{{ $video['youtube_id'] }}?autoplay=1&rel=0" title="{{ $title }}"
                                    allow="autoplay; encrypted-media; picture-in-picture; fullscreen" allowfullscreen></iframe>
                            </template>
                        @else
                            <span class="video-play" aria-hidden="true">
                                <span class="play-circle"><svg viewBox="0 0 26 29" width="26" height="29" focusable="false"><path d="M0 0l26 14.5L0 29z" fill="currentColor" /></svg></span>
                            </span>
                        @endif
                    </div>
                    <p class="video-title"><bdi>{{ $title }}</bdi></p>
                </li>
            @endforeach
        </ul>
    </div>
</section>
