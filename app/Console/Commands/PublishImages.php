<?php

namespace App\Console\Commands;

use App\Support\Picture;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class PublishImages extends Command
{
    protected $signature = 'site:images';

    protected $description = 'Make the light AVIF and WebP copies of the pictures in resources/images';

    public function handle(): int
    {
        if (! function_exists('imageavif') || ! function_exists('imagewebp')) {
            $this->error('PHP on this computer needs the GD extension with AVIF and WebP support.');

            return self::FAILURE;
        }

        foreach (['book', ...array_map(fn ($key) => "gallery/{$key}", config('site.gallery'))] as $name) {
            $original = collect(['jpg', 'jpeg', 'png', 'webp'])
                ->map(fn ($extension) => resource_path("images/{$name}.{$extension}"))
                ->first(fn ($path) => File::exists($path));

            $image = $original ? @imagecreatefromstring(File::get($original)) : false;

            if (! $image || imagesx($image) < max(Picture::WIDTHS)) {
                $this->error("resources/images/{$name} must be a JPG, PNG or WebP at least ".max(Picture::WIDTHS).' pixels wide.');

                return self::FAILURE;
            }

            imagepalettetotruecolor($image);
            $picture = new Picture($name);
            File::ensureDirectoryExists(dirname(public_path($picture->file(0, 'webp'))));

            foreach (Picture::WIDTHS as $width) {
                $copy = imagescale($image, $width, -1, IMG_BICUBIC);
                imagewebp($copy, public_path($picture->file($width, 'webp')), 82);
                imageavif($copy, public_path($picture->file($width, 'avif')), 62);
            }

            $this->line("{$name}: done");
        }

        return self::SUCCESS;
    }
}
