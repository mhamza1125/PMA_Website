<?php

namespace App\Models;

use App\Enums\CancelReason;
use App\Enums\OrderStatus;
use App\Support\Contact;
use App\Support\Money;
use Database\Factories\OrderFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class Order extends Model
{
    /** @use HasFactory<OrderFactory> */
    use HasFactory;

    protected $fillable = [
        'order_number', 'form_token',
        'name', 'phone', 'whatsapp', 'email', 'city', 'area', 'address', 'landmark', 'notes',
        'quantity', 'unit_price', 'delivery_charge', 'total',
        'status', 'cancel_reason', 'duplicate_of_id',
        'courier_name', 'tracking_number', 'printed_at', 'purchase_tracked_at',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'unit_price' => 'integer',
            'delivery_charge' => 'integer',
            'total' => 'integer',
            'status' => OrderStatus::class,
            'cancel_reason' => CancelReason::class,
            'printed_at' => 'datetime',
            'purchase_tracked_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::created(fn (Order $order) => $order->statusHistory()->create(['to_status' => $order->status]));
    }

    public function statusHistory(): HasMany
    {
        return $this->hasMany(OrderStatusHistory::class)->orderBy('id');
    }

    public function internalNotes(): HasMany
    {
        return $this->hasMany(OrderNote::class)->latest('id');
    }

    /** The earlier order this one may be a repeat of. */
    public function duplicateOf(): BelongsTo
    {
        return $this->belongsTo(self::class, 'duplicate_of_id');
    }

    /** Later orders flagged as a possible repeat of this one. */
    public function duplicates(): HasMany
    {
        return $this->hasMany(self::class, 'duplicate_of_id');
    }

    public function getRouteKeyName(): string
    {
        return 'order_number';
    }

    public function formattedTotal(?string $locale = null): string
    {
        return Money::format($this->total, $locale);
    }

    public function fullAddress(): string
    {
        return "{$this->streetAddress()}, {$this->city}";
    }

    public function streetAddress(): string
    {
        return implode(', ', array_filter([$this->address, $this->landmark, $this->area]));
    }

    /** Opens a WhatsApp chat with the buyer, with the confirmation message in Urdu typed in. */
    public function whatsappConfirmationUrl(): string
    {
        return Contact::whatsappLink($this->whatsapp ?? $this->phone, __('whatsapp.confirmation', [
            'name' => $this->name,
            'title' => __('book.title', [], 'ur'),
            'number' => $this->order_number,
            'quantity' => $this->quantity,
            'total' => $this->formattedTotal('ur'),
            'address' => $this->fullAddress(),
        ], 'ur'));
    }

    /** True for the first caller only, even when two requests arrive together. */
    public function claimPurchaseEvent(): bool
    {
        return static::whereKey($this->getKey())->whereNull('purchase_tracked_at')->update(['purchase_tracked_at' => now()]) === 1;
    }

    /**
     * Move the order to a new status and record it. Returns false when the order
     * cannot go there, for example because another tab already changed it.
     */
    public function changeStatus(OrderStatus $to, ?CancelReason $reason = null): bool
    {
        if (($to === OrderStatus::Cancelled) !== ($reason !== null)) {
            throw new InvalidArgumentException('A reason is needed for cancelled orders, and only for those.');
        }

        return DB::transaction(function () use ($to, $reason) {
            $from = static::whereKey($this->getKey())->lockForUpdate()->firstOrFail()->status;

            if (! $from->canBecome($to)) {
                return false;
            }

            $this->update(['status' => $to, 'cancel_reason' => $reason]);
            $this->statusHistory()->create(['from_status' => $from, 'to_status' => $to, 'cancel_reason' => $reason]);

            return true;
        });
    }
}
