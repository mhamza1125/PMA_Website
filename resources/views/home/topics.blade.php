<section id="topics" class="bg-bench">
    <div class="section">
        <x-section-heading :title="__('home.topics.title')" :intro="__('home.topics.intro')" />

        {{-- Laid out like the numbered screw trays on a repair mat, in the order of a real repair. --}}
        <ol class="mt-8 grid gap-px overflow-hidden rounded-xl border-4 border-mat-700 bg-mat-700 sm:grid-cols-2 lg:grid-cols-3">
            @foreach (__('home.topics.items') as [$topic, $detail])
                <li class="flex gap-4 bg-white p-5">
                    <span class="ltr grid size-9 shrink-0 place-items-center rounded bg-mat-100 font-display text-lg font-bold text-mat-700" aria-hidden="true">{{ $loop->iteration }}</span>
                    <div>
                        <h3 class="text-lg">{{ $topic }}</h3>
                        <p class="mt-1 text-ink-soft">{{ $detail }}</p>
                    </div>
                </li>
            @endforeach
        </ol>
    </div>
</section>
