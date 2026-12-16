@props(['sizes'])

{{-- A real object on the table: CSS only, so it costs no extra download. --}}
<div {{ $attributes->class('book') }}>
    <div class="book-body">
        <div class="book-back"></div>
        <div class="book-pages"></div>
        <div class="book-front">
            <x-picture name="book" :alt="__('home.hero.image_alt', $book)" :sizes="$sizes" first />
        </div>
    </div>
</div>
