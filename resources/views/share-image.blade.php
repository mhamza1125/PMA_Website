{{-- The picture shown when the link is shared. Open /share-image?lang=ur and ?lang=en on your
     own computer and save each as a 1200 x 630 screenshot: public/images/share-ur.jpg, share-en.jpg. --}}
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ config('site.locales.'.app()->getLocale().'.dir') }}">
<head>
    <meta charset="utf-8">
    <title>1200 × 630</title>
    @vite('resources/css/app.css')
    <style>
        body { width: 1200px; height: 630px; overflow: hidden; background: #f7f6f1; }
        .book { --thick: 40px; }
    </style>
</head>
<body>
    <div class="grid h-full grid-cols-[640px_1fr] items-center ps-16">
        <div>
            <h1 class="{{ app()->getLocale() === 'ur' ? 'text-[58px]' : 'text-[70px] leading-[74px] tracking-tight [text-wrap:wrap]' }} font-extrabold">{{ __('home.hero.headline') }}</h1>
            <p class="mt-8 flex items-center gap-4 text-[28px] font-semibold"><x-cash-icon class="size-11 text-leaf" /> {{ __('common.pay_on_delivery') }}</p>
        </div>
        <div class="relative grid h-full place-items-center">
            <div class="absolute h-[78%] w-[94%] rounded-[50%] bg-mint"></div>
            <x-book sizes="340px" class="relative w-[340px]" />
        </div>
    </div>
</body>
</html>
