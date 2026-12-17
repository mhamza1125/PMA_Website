@props(['photo' => null])

{{--
    The book cover. Until a real photo exists it is drawn: title, subtitle, the phone
    drawing and the author. To use a photo, pass its address: <x-book-cover photo="/images/cover.jpg" />
    The width comes from the parent (--cover-width); every size inside scales with it.
--}}
<figure {{ $attributes->class('cover') }}>
    @if ($photo)
        <img src="{{ $photo }}" alt="{{ __('home.hero.image_alt', $book) }}" class="cover-photo" width="330" height="462">
    @else
        <div class="cover-drawn" role="img" aria-label="{{ __('home.hero.image_alt', $book) }}">
            <div class="cover-head">
                <p class="cover-title"><bdi>{{ $book['title'] }}</bdi></p>
                <p class="cover-subtitle">{{ __('home.cover.subtitle') }}</p>
            </div>
            <div class="cover-picture">
                <img src="{{ asset('images/phone-layers.svg') }}" alt="" width="360" height="382">
            </div>
            <p class="cover-author"><bdi>{{ $book['author'] }}</bdi></p>
        </div>
    @endif
</figure>
