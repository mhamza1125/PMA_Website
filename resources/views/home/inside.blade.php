{{--
    Sample pages of the book. The drawn pages are placeholders: when photos of real pages
    exist, put an <img> inside .sample-sheet instead of the drawing.
--}}
@php
    $pageIcons = ['opening-phone', 'screen', 'multimeter', 'battery'];
@endphp

<section id="inside" class="home-section" aria-labelledby="inside-title" x-data="slider">
    <div class="shell">
        <div class="section-head">
            <h2 id="inside-title" class="section-title">{{ __('home.inside.title') }}</h2>
            <div class="slider-arrows">
                <button type="button" class="round-button" x-on:click="move(-1)" x-bind:disabled="atStart" aria-label="{{ __('common.previous') }}" aria-controls="inside-track">
                    <svg viewBox="0 0 12 18" width="12" height="18" class="flip-rtl" aria-hidden="true" focusable="false"><path d="M12 0v18L0 9z" fill="currentColor" /></svg>
                </button>
                <button type="button" class="round-button" x-on:click="move(1)" x-bind:disabled="atEnd" aria-label="{{ __('common.next') }}" aria-controls="inside-track">
                    <svg viewBox="0 0 12 18" width="12" height="18" class="flip-rtl" aria-hidden="true" focusable="false"><path d="M0 0v18l12-9z" fill="currentColor" /></svg>
                </button>
            </div>
        </div>

        <ul id="inside-track" class="sample-track" x-ref="track" x-on:scroll.debounce.60ms="update" aria-label="{{ __('home.inside.pages') }}">
            @foreach ($pageIcons as $icon)
                @php($caption = __('home.inside.caption', ['n' => $loop->iteration]))
                <li class="sample">
                    <button type="button" class="sample-page" x-on:click="open({{ $loop->index }})" aria-label="{{ __('home.inside.open', ['caption' => $caption]) }}" aria-haspopup="dialog">
                        <span class="sample-sheet" aria-hidden="true">
                            <span class="sample-heading"></span>
                            <span class="sample-picture"><x-topic-icon :name="$icon" /></span>
                            <span class="sample-lines"><span></span><span></span><span></span><span></span><span></span><span></span></span>
                        </span>
                    </button>
                    <p class="sample-caption"><bdi>{{ $caption }}</bdi></p>
                </li>
            @endforeach
        </ul>

        <div class="slider-dots">
            @foreach ($pageIcons as $icon)
                <button type="button" class="slider-dot" x-on:click="goTo({{ $loop->index }})" x-bind:aria-current="(active === {{ $loop->index }}).toString()"
                    aria-label="{{ __('home.inside.go_to', ['n' => $loop->iteration]) }}" aria-controls="inside-track"></button>
            @endforeach
        </div>
    </div>

    {{-- The tapped page, larger. Esc, the close button or a tap outside closes it. --}}
    <dialog x-ref="dialog" class="sample-dialog" aria-labelledby="sample-dialog-title" x-on:click.self="close()">
        <div class="sample-dialog-body">
            <div class="sample-dialog-head">
                <p id="sample-dialog-title" class="sample-caption"><bdi x-text="caption"></bdi></p>
                <button type="button" class="round-button" x-on:click="close()" aria-label="{{ __('common.close') }}">
                    <svg viewBox="0 0 20 20" width="20" height="20" aria-hidden="true" focusable="false"><path d="M2 2l16 16M18 2 2 18" stroke="currentColor" stroke-width="3" /></svg>
                </button>
            </div>
            <div x-ref="large" class="sample-sheet sample-sheet-large" aria-hidden="true"></div>
        </div>
    </dialog>
</section>
