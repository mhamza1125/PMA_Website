<?php

namespace App\Models;

use App\Enums\CancelReason;
use App\Enums\OrderStatus;
use Illuminate\Database\Eloquent\Model;

class OrderStatusHistory extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = ['from_status', 'to_status', 'cancel_reason'];

    protected function casts(): array
    {
        return [
            'from_status' => OrderStatus::class,
            'to_status' => OrderStatus::class,
            'cancel_reason' => CancelReason::class,
        ];
    }
}
