<section id="faq" class="border-t border-slate-200">
    <div class="section max-w-3xl">
        <x-section-heading :title="__('home.faq.title')" />

        <div class="mt-6 divide-y divide-slate-300 border-y border-slate-300">
            @foreach (__('home.faq.items', $book) as [$question, $answer])
                <details name="faq" class="group">
                    <summary class="flex min-h-14 cursor-pointer list-none items-center justify-between gap-4 py-3 text-lg font-semibold [&::-webkit-details-marker]:hidden">
                        {{ $question }}
                        <svg viewBox="0 0 24 24" class="size-6 shrink-0 text-mat-600 transition group-open:rotate-45" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><path d="M12 5v14M5 12h14" /></svg>
                    </summary>
                    <p class="pb-5 text-ink-soft">{{ $answer }}</p>
                </details>
            @endforeach
        </div>
    </div>
</section>
