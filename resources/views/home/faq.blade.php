@use('App\Support\Contact')
@use('App\Support\Money')
@use('App\Support\Text')

<section id="faq" class="home-section" aria-labelledby="faq-title">
    <div class="shell faq-grid">
        <div class="faq-intro">
            <h2 id="faq-title" class="section-title">{{ __('home.faq.title') }}</h2>
            <p class="faq-help">{{ Text::html('home.faq.help', ['whatsapp' => Contact::whatsapp()]) }}</p>
        </div>

        <div class="faq-list">
            @foreach (__('home.faq.items') as [$question, $answer])
                <details class="faq-item" @if ($loop->first) open @endif>
                    <summary class="faq-question">
                        <span>{{ $question }}</span>
                        <svg class="faq-icon" viewBox="0 0 16 16" width="16" height="16" aria-hidden="true" focusable="false">
                            <path d="M0 8h16" stroke="currentColor" stroke-width="2.5" />
                            <path class="faq-icon-plus" d="M8 0v16" stroke="currentColor" stroke-width="2.5" />
                        </svg>
                    </summary>
                    <p class="faq-answer">{{ Text::fill($answer, [...$book, 'total' => Money::format($pricing->total(1))]) }}</p>
                </details>
            @endforeach
        </div>
    </div>
</section>
