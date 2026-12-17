<section id="learn" class="home-section" aria-labelledby="learn-title">
    <div class="shell">
        <h2 id="learn-title" class="section-title">{{ __('home.learn.title') }}</h2>
        {{-- One panel, split into nine by thin white lines. --}}
        <ul class="learn-grid">
            @foreach (__('home.learn.topics') as $icon => $topic)
                <li class="learn-item">
                    <x-topic-icon :name="$icon" class="learn-icon" />
                    <span class="learn-label">{{ $topic }}</span>
                </li>
            @endforeach
        </ul>
    </div>
</section>
