<?php

namespace App\Support;

use App\Enums\OrderStatus;
use App\Models\Order;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

/**
 * The search and filters above the order list. The CSV export uses the same ones.
 * Values that make no sense are ignored.
 */
class OrderFilter
{
    public readonly ?string $search;

    public readonly ?OrderStatus $status;

    public readonly ?string $from;

    public readonly ?string $to;

    public readonly bool $duplicates;

    public readonly ?string $printed;

    public function __construct(Request $request)
    {
        $text = fn (string $key) => is_string($request->query($key)) ? trim($request->query($key)) : '';

        $this->search = $text('q') ?: null;
        $this->status = OrderStatus::tryFrom($text('status'));
        $this->from = $this->day($text('from'))?->format('Y-m-d');
        $this->to = $this->day($text('to'))?->format('Y-m-d');
        $this->duplicates = $text('duplicates') === '1';
        $this->printed = in_array($text('printed'), ['yes', 'no'], true) ? $text('printed') : null;
    }

    /** @return Builder<Order> newest first */
    public function query(): Builder
    {
        return Order::query()
            ->when($this->search, fn (Builder $query) => $query->where(fn (Builder $query) => $this->applySearch($query)))
            ->when($this->status, fn (Builder $query) => $query->where('status', $this->status))
            ->when($this->from, fn (Builder $query) => $query->where('created_at', '>=', $this->day($this->from)->utc()))
            ->when($this->to, fn (Builder $query) => $query->where('created_at', '<', $this->day($this->to)->addDay()->utc()))
            ->when($this->duplicates, fn (Builder $query) => $query->whereNotNull('duplicate_of_id'))
            ->when($this->printed, fn (Builder $query) => $this->printed === 'yes' ? $query->whereNotNull('printed_at') : $query->whereNull('printed_at'))
            ->latest('id');
    }

    /** @return array<string, string> the active filters, for links */
    public function parameters(): array
    {
        return array_filter([
            'q' => $this->search,
            'status' => $this->status?->value,
            'from' => $this->from,
            'to' => $this->to,
            'duplicates' => $this->duplicates ? '1' : null,
            'printed' => $this->printed,
        ], fn ($value) => $value !== null);
    }

    private function applySearch(Builder $query): void
    {
        foreach (['order_number', 'name', 'city'] as $column) {
            $query->orWhereLike($column, "%{$this->search}%");
        }

        // Phones are stored as 923..., but people type 0300-... or only a part of the number.
        $digits = preg_replace('/\D+/', '', PhoneNumber::latinDigits($this->search));

        if (strlen($digits) >= 4) {
            $query->orWhereLike('phone', '%'.preg_replace('/^0/', '92', $digits).'%');
        }
    }

    /** Midnight in Pakistan at the start of the given day. */
    private function day(string $value): ?CarbonImmutable
    {
        if (! preg_match('/^(\d{4})-(\d{2})-(\d{2})$/D', $value, $parts) || ! checkdate((int) $parts[2], (int) $parts[3], (int) $parts[1])) {
            return null;
        }

        return CarbonImmutable::parse($value, config('site.timezone'))->startOfDay();
    }
}
