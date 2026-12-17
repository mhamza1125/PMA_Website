<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Support\Locale;
use App\Support\Picture;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_sections_appear_in_both_languages(): void
    {
        foreach (['ur', 'en'] as $locale) {
            app()->setLocale($locale);

            $this->get(Locale::home($locale))->assertOk()->assertSeeInOrder([
                __('order.title'),
                __('home.steps.title'),
                __('home.learn.title'),
                __('home.inside.title'),
                __('home.videos.title'),
                __('home.faq.title'),
                __('common.nav.track'),
                __('common.footer.privacy'),
            ]);
        }
    }

    public function test_no_lang_key_or_unfilled_variable_is_visible(): void
    {
        foreach (['ur', 'en'] as $locale) {
            $text = strip_tags(preg_replace('/<(script|style).*?<\/\1>/s', '', $this->get(Locale::home($locale))->getContent()));

            $this->assertDoesNotMatchRegularExpression('/\b(home|common|order|tracking|book|status)\.[a-z_]+\b/', $text);
            $this->assertDoesNotMatchRegularExpression('/(?<![a-z]):[a-z_]{3,}/', $text);
        }
    }

    public function test_price_and_delivery_come_from_the_settings(): void
    {
        Setting::store(['book_price' => 2350, 'delivery_mode' => 'fixed', 'delivery_charge' => 275]);
        $this->get('/en')->assertSee('Rs 2,625')->assertSeeText('Book Rs 2,350 + delivery Rs 275');

        Setting::store(['delivery_mode' => 'free']);
        $this->get('/en')->assertSee('Rs 2,350')->assertSeeText('Book Rs 2,350, free delivery')->assertDontSee('275');
    }

    public function test_videos_load_nothing_from_youtube_until_clicked(): void
    {
        config(['site.videos' => [['key' => 'intro', 'youtube_id' => 'abc123XYZ_-']]]);

        $html = $this->get('/')->assertSee(__('home.videos.play', ['title' => __('home.videos.titles.intro')]), false)->getContent();

        // The iframe exists only inside a <template>, which the browser does not load.
        $this->assertStringNotContainsString('<iframe', preg_replace('/<template.*?<\/template>/s', '', $html));
        $this->assertStringContainsString('youtube-nocookie.com/embed/abc123XYZ_-', $html);
    }

    public function test_contact_numbers_become_links_once_filled_in(): void
    {
        $this->get('/')->assertDontSee('tel:', false)->assertDontSee('wa.me', false);

        config(['site.phone' => '0300-1234567', 'site.whatsapp' => '+923007654321']);

        $this->get('/')
            ->assertSee('tel:+923001234567', false)
            ->assertSee('0300-1234567')
            ->assertSee('https://wa.me/923007654321', false);
    }

    public function test_share_preview_tags_and_files_exist(): void
    {
        $this->get('/en')
            ->assertSee('<meta property="og:image" content="http://localhost/images/share-en.jpg">', false)
            ->assertSee('<meta property="og:title"', false)
            ->assertSee('<meta name="description"', false);

        $files = ['images/share-en.jpg', 'images/share-ur.jpg', 'images/logo.svg', 'favicon.ico', 'favicon.svg', 'apple-touch-icon.png'];

        foreach (['book', ...array_map(fn ($key) => "gallery/{$key}", config('site.gallery'))] as $name) {
            foreach (Picture::WIDTHS as $width) {
                array_push($files, "images/{$name}-{$width}.avif", "images/{$name}-{$width}.webp");
            }
        }

        foreach ($files as $file) {
            $this->assertFileExists(public_path($file));
        }
    }

    public function test_videos_without_a_youtube_id_have_no_play_button(): void
    {
        config(['site.videos' => [['key' => 'intro', 'youtube_id' => null]]]);

        $this->get('/')->assertDontSee('youtube', false)->assertDontSee('class="video-play" x-show', false);
    }

    public function test_placeholders_stay_visible(): void
    {
        $this->get('/en')->assertSee('[DELIVERY TIME]')->assertSee('[SAMPLE PAGE 1]')->assertSee('[VIDEO TITLE 1]');
    }
}
