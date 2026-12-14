<section id="videos">
    <div class="section">
        <x-section-heading :title="__('home.videos.title')" :intro="__('home.videos.intro')" />

        <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach (config('site.videos') as $video)
                <x-video :youtube-id="$video['youtube_id']" :title="__('home.videos.titles.'.$video['key'])" />
            @endforeach
        </div>
    </div>
</section>
