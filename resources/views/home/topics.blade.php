<section id="topics" class="section">
    <div class="wrap">
        <x-section-heading :title="__('home.topics.title')" :intro="__('home.topics.intro')" />

        <ol class="mt-10 grid gap-x-8 md:grid-cols-2 lg:mt-16 lg:grid-cols-3 lg:gap-y-8">
            @foreach (__('home.topics.items') as [$topic, $detail])
                <li class="fade-in flex gap-5 border-t border-line py-6 lg:block lg:pb-8">
                    <span class="numeral w-14 shrink-0 font-display text-[40px] leading-none font-extrabold tabular-nums lg:text-[56px]" aria-hidden="true">{{ sprintf('%02d', $loop->iteration) }}</span>
                    <div class="lg:mt-6">
                        <h3 class="title-3">{{ $topic }}</h3>
                        <p class="mt-1 lg:mt-2 lg:pe-6">{{ $detail }}</p>
                    </div>
                </li>
            @endforeach
        </ol>
    </div>
</section>
