<section id="topics" class="section">
    <div class="wrap">
        <x-section-heading :title="__('home.topics.title')" :intro="__('home.topics.intro')" />

        {{-- A slider on phones and tablets, a compact grid of nine on wide screens. --}}
        <x-slider :label="__('home.topics.title')" class="mt-10 lg:mt-14" track="lg:grid lg:grid-cols-3 lg:overflow-visible" controls="lg:hidden">
            @foreach (__('home.topics.items') as [$topic, $detail])
                <li class="w-[80vw] max-w-80 shrink-0 snap-start rounded-card border border-line bg-paper p-6 lg:flex lg:w-auto lg:max-w-none lg:gap-5">
                    <span class="numeral block font-display text-[40px] leading-none font-extrabold tabular-nums" aria-hidden="true">{{ sprintf('%02d', $loop->iteration) }}</span>
                    <div class="mt-4 lg:mt-0">
                        <h3 class="title-3">{{ $topic }}</h3>
                        <p class="small mt-2">{{ $detail }}</p>
                    </div>
                </li>
            @endforeach
        </x-slider>
    </div>
</section>
