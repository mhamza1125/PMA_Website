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
            ->assertSee(trans('home.hero.headline', [], 'ur'));
    }

    public function test_chosen_language_is_remembered(): void
    {
        $this->get('/?lang=en')->assertSee('<html lang="en" dir="ltr">', false);
        $this->get('/')->assertSee(trans('home.hero.headline', [], 'en'));

        $this->get('/?lang=ur');
        $this->get('/')->assertSee('dir="rtl"', false);
    }

    public function test_unknown_language_is_ignored(): void
    {
        $this->get('/?lang=fr')->assertOk()->assertSee('lang="ur"', false);
        $this->get('/?lang[]=en')->assertOk()->assertSee('lang="ur"', false);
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
