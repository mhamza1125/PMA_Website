@use('App\Support\Contact')
@use('App\Support\Money')
@use('App\Support\PhoneNumber')
<!DOCTYPE html>
<html lang="ur">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body style="margin:0;background:#f7f6f1;color:#0f3a29;font-family:Arial,sans-serif">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0">
<tr><td align="center" style="padding:24px 12px">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;background:#ffffff;border-radius:8px">
@foreach (config('site.locales') as $locale => $language)
    @php
        $urdu = $language['dir'] === 'rtl';
        $start = $urdu ? 'right' : 'left';
        $end = $urdu ? 'left' : 'right';
        $facts = trans('book', [], $locale);
        $total = $order->formattedTotal($locale);
        $t = fn (string $key, array $replace = []) => __($key, $replace, $locale);
    @endphp
    <tr><td dir="{{ $language['dir'] }}" lang="{{ $locale }}" align="{{ $start }}" style="padding:28px 24px;text-align:{{ $start }};font-size:16px;line-height:{{ $urdu ? '2.1' : '1.5' }};@if ($urdu)font-family:'Noto Nastaliq Urdu','Jameel Noori Nastaleeq',Tahoma,Arial,sans-serif;@endif{{ $loop->first ? '' : 'border-top:6px solid #0f3a29;' }}">
        <p style="margin:0 0 8px">{{ $t('email.greeting', ['name' => $order->name]) }}</p>
        <p style="margin:0 0 20px">{{ $t('email.received', $facts) }}</p>

        <p style="margin:0;color:#0f3a29">{{ $t('email.number') }}</p>
        <p style="margin:0 0 20px;font-family:Arial,sans-serif;font-size:28px;line-height:1.3;font-weight:bold;color:#0f3a29"><span dir="ltr">{{ $order->order_number }}</span></p>

        <table width="100%" cellpadding="0" cellspacing="0" dir="{{ $language['dir'] }}" style="font-size:16px;margin-bottom:20px">
            <tr>
                <td align="{{ $start }}" style="padding:6px 0">{{ $facts['title'] }} <span dir="ltr">({{ $order->quantity }} × {{ number_format($order->unit_price) }})</span></td>
                <td align="{{ $end }}" style="padding:6px 0">{{ Money::format($order->quantity * $order->unit_price, $locale) }}</td>
            </tr>
            <tr>
                <td align="{{ $start }}" style="padding:6px 0">{{ $t('order.summary.delivery') }}</td>
                <td align="{{ $end }}" style="padding:6px 0">{{ $order->delivery_charge > 0 ? Money::format($order->delivery_charge, $locale) : $t('order.summary.free') }}</td>
            </tr>
            <tr>
                <td align="{{ $start }}" style="padding:10px 0;border-top:1px solid #73897c;font-weight:bold">{{ $t('order.summary.total') }}</td>
                <td align="{{ $end }}" style="padding:10px 0;border-top:1px solid #73897c;font-weight:bold">{{ $total }}</td>
            </tr>
        </table>

        <p style="margin:0;color:#0f3a29">{{ $t('email.address') }}</p>
        <p dir="auto" style="margin:0 0 12px;text-align:{{ $start }}">{{ $order->fullAddress() }}</p>
        <p style="margin:0;color:#0f3a29">{{ $t('email.phone') }}</p>
        <p style="margin:0 0 20px"><span dir="ltr">{{ PhoneNumber::display($order->phone) }}</span></p>

        <p style="margin:0 0 4px;font-weight:bold">{{ $t('email.next_title') }}</p>
        <ol style="margin:0 0 20px;padding-{{ $start }}:24px">
            @foreach ($t('email.next', [...$facts, 'total' => $total]) as $step)
                <li>{{ $step }}</li>
            @endforeach
        </ol>

        <p style="margin:0 0 20px"><a href="{{ route('track', ['lang' => $locale]) }}" style="display:inline-block;background:#0f3a29;color:#ffffff;font-weight:bold;text-decoration:none;padding:8px 24px;border-radius:6px">{{ $t('email.track') }}</a></p>
        <p style="margin:0;color:#0f3a29">{{ $t('email.contact', ['phone' => "\u{2066}".Contact::phone()."\u{2069}", 'whatsapp' => "\u{2066}".Contact::whatsapp()."\u{2069}"]) }}</p>
    </td></tr>
@endforeach
</table>
</td></tr>
</table>
</body>
</html>
