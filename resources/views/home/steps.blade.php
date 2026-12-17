@use('App\Support\Money')
@use('App\Support\Text')

<section id="how" class="steps-band" aria-labelledby="how-title">
    <div class="shell">
        <h2 id="how-title" class="section-title">{{ __('home.steps.title') }}</h2>
        <ol class="steps">
            @foreach (__('home.steps.items') as [$title, $text])
                <li class="step">
                    <span class="step-number" aria-hidden="true">{{ $loop->iteration }}</span>
                    <h3 class="step-title">{{ $title }}</h3>
                    <p class="step-text">{{ Text::fill($text, [...$book, 'total' => Money::format($pricing->total(1))]) }}</p>
                </li>
            @endforeach
        </ol>
    </div>
</section>
