<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Arr;
use Tests\TestCase;

class LanguageTest extends TestCase
{
    use RefreshDatabase;

    public function test_first_visit_is_urdu_and_right_to_left(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('<html lang="ur" dir="rtl">', false)
            ->assertSeeInOrder(explode("\n", trans('home.hero.headline', [], 'ur')));
    }

    public function test_english_has_its_own_address(): void
    {
        $this->get('/en')
            ->assertOk()
            ->assertSee('<html lang="en" dir="ltr">', false)
            ->assertSee('<link rel="alternate" hreflang="ur" href="http://localhost">', false)
            ->assertSee('<link rel="alternate" hreflang="en" href="http://localhost/en">', false)
            ->assertSee('<link rel="canonical" href="http://localhost/en">', false);
    }

    public function test_old_lang_links_move_to_the_right_address_and_keep_ad_tracking(): void
    {
        $this->get('/?lang=en&utm_source=fb')->assertStatus(301)->assertRedirect('http://localhost/en?utm_source=fb');
        $this->get('/en?lang=ur')->assertStatus(301)->assertRedirect('http://localhost');
    }

    public function test_home_language_is_remembered_for_other_pages(): void
    {
        $this->get('/en');
        $this->get(route('track'))->assertSee('<html lang="en" dir="ltr">', false);

        $this->get('/');
        $this->get(route('track'))->assertSee('dir="rtl"', false);
    }

    public function test_unknown_language_is_ignored(): void
    {
        $this->get('/?lang=fr')->assertRedirect('http://localhost');
        $this->get('/?lang[]=en')->assertRedirect('http://localhost');
        $this->get('/')->assertSee('lang="ur"', false);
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
