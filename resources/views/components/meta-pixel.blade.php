@props(['purchase' => null])

@if ($pixelId = \App\Models\Setting::values()['meta_pixel_id'])
    <script>
        !function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');
        fbq('init', @js($pixelId));
        fbq('track', 'PageView');
        @if ($purchase)
            fbq('track', 'Purchase', { value: {{ $purchase->total }}, currency: 'PKR' }, { eventID: @js($purchase->order_number) });
        @endif
    </script>
    <noscript><img height="1" width="1" style="display:none" alt="" src="https://www.facebook.com/tr?id={{ $pixelId }}&ev=PageView&noscript=1"></noscript>
@endif
