<section id="videos" class="section bg-paper">
    <div class="wrap">
        <x-section-heading :title="__('home.videos.title')" :intro="__('home.videos.intro')" />

        <x-slider :label="__('home.videos.title')" class="mt-10 lg:mt-14">
            @foreach (config('site.videos') as $video)
                <li class="w-[80vw] max-w-96 shrink-0 snap-start md:w-[calc((100%-3rem)/3)] md:max-w-none">
                    <x-video :youtube-id="$video['youtube_id']" :title="__('home.videos.titles.'.$video['key'])" />
                </li>
            @endforeach
        </x-slider>
    </div>
</section>
