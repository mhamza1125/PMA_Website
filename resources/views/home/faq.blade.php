<section id="faq" class="section bg-paper">
    <div class="wrap grid gap-x-8 gap-y-8 lg:grid-cols-12">
        <div class="lg:col-span-4">
            <x-section-heading :title="__('home.faq.title')" />
        </div>

        <div class="border-b border-line lg:col-span-8">
            @foreach (__('home.faq.items', $book) as [$question, $answer])
                <details name="faq" class="group border-t border-line" @if ($loop->first) open @endif>
                    <summary class="title-3 flex min-h-16 cursor-pointer list-none items-center justify-between gap-6 py-4 font-semibold [&::-webkit-details-marker]:hidden">
                        {{ $question }}
                        <svg viewBox="0 0 24 24" class="size-6 shrink-0 text-leaf transition-transform group-open:rotate-45" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14" /></svg>
                    </summary>
                    <p class="pb-6 lg:pe-16">{{ $answer }}</p>
                </details>
            @endforeach
        </div>
    </div>
</section>
