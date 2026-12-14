
<footer id="contact" class="bg-mat-900 pb-28 text-mat-100 md:pb-10">
    <div class="mx-auto grid max-w-6xl gap-8 px-4 pt-10 md:grid-cols-2">
        <div>
            <p class="flex items-center gap-3 font-display text-xl font-bold text-white">
                <img src="{{ asset('images/logo.svg') }}" alt="" width="48" height="48" class="size-12">
                {{ $book['business'] }}
            </p>
            <p class="mt-5">{{ __('common.footer.questions') }}</p>
            <x-contact-links class="mt-3" />
        </div>
        <div class="max-w-prose text-sm">
            <h2 class="text-base text-white">{{ __('common.footer.privacy_title') }}</h2>
            <p class="mt-1">{{ __('common.footer.privacy') }}</p>
        </div>
    </div>
</footer>
