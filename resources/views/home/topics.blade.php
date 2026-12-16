<section id="topics" class="section">
    <div class="wrap">
        <x-section-heading :title="__('home.topics.title')" :intro="__('home.topics.intro')" />

        <ol class="mt-8 grid grid-cols-2 gap-2 sm:gap-3 lg:mt-12 lg:grid-cols-3 lg:gap-4">
            @foreach (__('home.topics.items') as $topic)
                <li class="flex min-h-16 items-center gap-2 rounded-card border border-line bg-paper px-3 py-2 sm:gap-4 sm:px-5 sm:py-3">
                    <span class="numeral w-7 shrink-0 font-display text-lg sm:w-10 sm:text-2xl font-extrabold tabular-nums" aria-hidden="true">{{ sprintf('%02d', $loop->iteration) }}</span>
                    <h3 class="text-[15px] leading-5 font-semibold sm:text-[17px] sm:leading-6 lg:text-lg">{{ $topic }}</h3>
                </li>
            @endforeach
        </ol>
    </div>
</section>
