<section id="videos" class="section bg-paper">
    <div class="wrap">
        <x-section-heading :title="__('home.videos.title')" :intro="__('home.videos.intro')" />

        <div class="mt-10 grid gap-8 md:grid-cols-3 lg:mt-16">
            @foreach (config('site.videos') as $video)
                <x-video :youtube-id="$video['youtube_id']" :title="__('home.videos.titles.'.$video['key'])" />
            @endforeach
        </div>
    </div>
</section>
