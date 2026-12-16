<?php

namespace App\Support;

/**
 * A picture from resources/images, published by "php artisan site:images" as
 * AVIF and WebP in several widths so that phones download only what they need.
 */
class Picture
{
    public const WIDTHS = [360, 540, 900];

    public function __construct(public readonly string $name) {}

    public function file(int $width, string $format): string
    {
        return "images/{$this->name}-{$width}.{$format}";
    }

    public function url(int $width = 900, string $format = 'webp'): string
    {
        return asset($this->file($width, $format));
    }

    public function srcset(string $format): string
    {
        return implode(', ', array_map(fn ($width) => $this->url($width, $format)." {$width}w", self::WIDTHS));
    }

    /**
     * Width and height, so the page does not jump while the picture loads.
     *
     * @return array{int, int}
     */
    public function size(): array
    {
        $size = @getimagesize(public_path($this->file(max(self::WIDTHS), 'webp')));

        return $size ? [$size[0], $size[1]] : [900, 1200];
    }
}
