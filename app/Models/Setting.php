<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Values the admin can change. Defaults come from config/site.php.
 */
class Setting extends Model
{
    protected $primaryKey = 'key';

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = ['key', 'value'];

    /**
     * @return array{book_price: int, delivery_mode: string, delivery_charge: int, meta_pixel_id: string}
     */
    public static function values(): array
    {
        $values = array_merge(config('site.defaults'), static::pluck('value', 'key')->all());

        return [
            'book_price' => (int) $values['book_price'],
            'delivery_mode' => (string) $values['delivery_mode'],
            'delivery_charge' => (int) $values['delivery_charge'],
            'meta_pixel_id' => (string) $values['meta_pixel_id'],
        ];
    }

    /**
     * @param  array<string, int|string|null>  $values
     */
    public static function store(array $values): void
    {
        foreach ($values as $key => $value) {
            static::updateOrCreate(['key' => $key], ['value' => (string) $value]);
        }
    }
}
