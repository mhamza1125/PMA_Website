<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Arr;
use Tests\TestCase;

class LanguageTest extends TestCase
{
    use RefreshDatabase;

    public function test_first_visit_is_english_and_left_to_right(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('<html lang="en" dir="ltr">', false)
            ->assertSeeInOrder(explode("\n", trans('home.hero.headline', [], 'en')))
            ->assertSee('<link rel="canonical" href="http://localhost">', false)
            ->assertSee('<link rel="alternate" hreflang="x-default" href="http://localhost">', false);
    }

    public function test_urdu_has_its_own_address(): void
    {
        $this->get('/ur')
            ->assertOk()
            ->assertSee('<html lang="ur" dir="rtl">', false)
            ->assertSeeInOrder(explode("\n", trans('home.hero.headline', [], 'ur')))
            ->assertSee('<link rel="alternate" hreflang="en" href="http://localhost">', false)
            ->assertSee('<link rel="alternate" hreflang="ur" href="http://localhost/ur">', false)
            ->assertSee('<link rel="canonical" href="http://localhost/ur">', false);
    }

    public function test_the_old_english_address_moves_to_the_home_page_and_keeps_ad_tracking(): void
    {
        $this->get('/en')->assertStatus(301)->assertRedirect('http://localhost');
        $this->get('/en?utm_source=fb&utm_campaign=book')->assertStatus(301)->assertRedirect('http://localhost?utm_source=fb&utm_campaign=book');
    }

    public function test_old_lang_links_move_to_the_right_address_and_keep_ad_tracking(): void
    {
        $this->get('/?lang=ur&utm_source=fb')->assertStatus(301)->assertRedirect('http://localhost/ur?utm_source=fb');
        $this->get('/ur?lang=en')->assertStatus(301)->assertRedirect('http://localhost');
    }

    public function test_home_language_is_remembered_for_other_pages(): void
    {
        $this->get('/ur');
        $this->get(route('track'))->assertSee('<html lang="ur" dir="rtl">', false);

        $this->get('/');
        $this->get(route('track'))->assertSee('<html lang="en" dir="ltr">', false);
    }

    public function test_other_pages_are_english_on_a_first_visit(): void
    {
        $this->get(route('track'))->assertSee('<html lang="en" dir="ltr">', false);
    }

    public function test_unknown_language_is_ignored(): void
    {
        $this->get('/?lang=fr')->assertRedirect('http://localhost');
        $this->get('/?lang[]=ur')->assertRedirect('http://localhost');
        $this->get('/')->assertSee('lang="en"', false);
    }

    public function test_both_languages_have_the_same_texts(): void
    {
        $files = array_map('basename', glob(lang_path('en/*.php')));
        $this->assertSame($files, array_map('basename', glob(lang_path('ur/*.php'))));

        foreach ($files as $file) {
            $english = Arr::dot(require lang_path("en/{$file}"));
            $urdu = Arr::dot(require lang_path("ur/{$file}"));

            $this->assertEqualsCanonicalizing(array_keys($english), array_keys($urdu), "Keys differ in {$file}");

            foreach ($english as $key => $text) {
                $this->assertSame($this->placeholders($text), $this->placeholders($urdu[$key]), "Placeholders differ in {$file}: {$key}");
            }
        }
    }

    /** @return list<string> */
    private function placeholders(string $text): array
    {
        preg_match_all('/:([a-z_]+)/', $text, $matches);
        $names = array_unique($matches[1]);
        sort($names);

        return $names;
    }
}
