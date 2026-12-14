<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Support\OrderFilter;
use App\Support\PhoneNumber;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportController extends Controller
{
    public function __invoke(OrderFilter $filter): StreamedResponse
    {
        $name = 'orders-'.now()->local('Y-m-d-His').'.csv';

        return response()->streamDownload(function () use ($filter) {
            $file = fopen('php://output', 'w');

            // Excel needs this mark to read the file as UTF-8 and show Urdu correctly.
            fwrite($file, "\u{FEFF}");

            foreach ($filter->query()->with('duplicateOf')->lazyByIdDesc(500) as $index => $order) {
                $row = $this->row($order);

                if ($index === 0) {
                    fputcsv($file, array_keys($row), escape: '');
                }

                fputcsv($file, array_map($this->safeCell(...), $row), escape: '');
            }

            fclose($file);
        }, $name, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /** @return array<string, string|int|null> */
    private function row(Order $order): array
    {
        return [
            'Order number' => $order->order_number,
            'Ordered at' => $order->created_at->local('Y-m-d H:i'),
            'Status' => $order->status->label(),
            'Cancel reason' => $order->cancel_reason?->label(),
            'Name' => $order->name,
            'Mobile' => PhoneNumber::display($order->phone),
            'WhatsApp' => PhoneNumber::display($order->whatsapp),
            'Email' => $order->email,
            'City' => $order->city,
            'Area' => $order->area,
            'Address' => $order->address,
            'Landmark' => $order->landmark,
            'Copies' => $order->quantity,
            'Price per copy' => $order->unit_price,
            'Delivery charge' => $order->delivery_charge,
            'Total' => $order->total,
            'Notes from buyer' => $order->notes,
            'Possible duplicate of' => $order->duplicateOf?->order_number,
            'Courier' => $order->courier_name,
            'Tracking number' => $order->tracking_number,
            'Slip printed at' => $order->printed_at?->local('Y-m-d H:i'),
        ];
    }

    /**
     * Excel runs a cell that starts with one of these signs as a formula, and
     * buyers type these texts. A leading apostrophe makes it plain text.
     */
    private function safeCell(string|int|null $value): string|int|null
    {
        return is_string($value) && preg_match('/^[=+\-@\t\r]/', $value) ? "'{$value}" : $value;
    }
}
