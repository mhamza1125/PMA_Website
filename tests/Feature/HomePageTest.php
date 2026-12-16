<?php

namespace Tests\Feature;

use App\Models\Setting;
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

            $this->get("/?lang={$locale}")->assertOk()->assertSeeInOrder([
                __('home.hero.headline'),
                __('home.topics.title'),
                __('home.gallery.title'),
                __('home.videos.title'),
                __('home.how.title'),
                __('order.title'),
                __('home.faq.title'),
                __('common.track_order'),
                __('common.footer.privacy_title'),
            ]);
        }
    }

    public function test_no_lang_key_or_unfilled_variable_is_visible(): void
    {
        foreach (['ur', 'en'] as $locale) {
            $text = strip_tags(preg_replace('/<(script|style).*?<\/\1>/s', '', $this->get("/?lang={$locale}")->getContent()));

            $this->assertDoesNotMatchRegularExpression('/\b(home|common|order|tracking|book|status)\.[a-z_]+\b/', $text);
            $this->assertDoesNotMatchRegularExpression('/(?<![a-z]):[a-z_]{3,}/', $text);
        }
    }

    public function test_price_and_delivery_come_from_the_settings(): void
    {
        Setting::store(['book_price' => 2350, 'delivery_mode' => 'fixed', 'delivery_charge' => 275]);
        $this->get('/?lang=en')->assertSee('Rs 2,350')->assertSee('Rs 275');

        Setting::store(['delivery_mode' => 'free']);
        $this->get('/')->assertSee('Free delivery')->assertDontSee('Rs 275');
    }

    public function test_videos_load_only_a_thumbnail_until_clicked(): void
    {
        config(['site.videos' => [['key' => 'intro', 'youtube_id' => 'abc123XYZ_-']]]);

        $html = $this->get('/')->assertSee('i.ytimg.com/vi/abc123XYZ_-/hqdefault.jpg', false)->getContent();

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
        $this->get('/?lang=en')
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
}
