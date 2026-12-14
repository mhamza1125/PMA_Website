<?php

/*
| Content the developer edits by hand. Text lives in lang/en and lang/ur.
| Price, delivery charge and the Meta Pixel ID are changed in /admin/settings.
*/

return [

    'locales' => [
        'ur' => ['name' => 'اردو', 'dir' => 'rtl'],
        'en' => ['name' => 'English', 'dir' => 'ltr'],
    ],

    // Dates are stored in UTC and shown in this timezone.
    'timezone' => 'Asia/Karachi',

    // Any usual Pakistani format works, e.g. 0300-1234567. Until a real number
    // is entered the text is shown as it is, without a link.
    'phone' => '[CONTACT PHONE]',
    'whatsapp' => '[WHATSAPP NUMBER]',

    // The part after "v=" in the YouTube address. While it is null the video
    // shows as a placeholder. Titles: lang/*/home.php, videos.titles.<key>
    'videos' => [
        ['key' => 'intro', 'youtube_id' => null],
        ['key' => 'inside', 'youtube_id' => null],
        ['key' => 'sample', 'youtube_id' => null],
    ],

    // Files in public/images/gallery. Captions: lang/*/home.php, gallery.captions.<key>
    'gallery' => [
        ['key' => 'cover', 'file' => 'cover.webp'],
        ['key' => 'contents', 'file' => 'contents.webp'],
        ['key' => 'diagram', 'file' => 'diagram.webp'],
        ['key' => 'steps', 'file' => 'steps.webp'],
        ['key' => 'tools', 'file' => 'tools.webp'],
        ['key' => 'back', 'file' => 'back.webp'],
    ],

    // Width and height of every gallery image, so the page does not jump.
    'gallery_size' => [900, 1200],

    'order' => [
        'max_quantity' => 10,
        // A form sent back faster than this was not filled in by a person.
        'min_seconds' => 3,
        'limits' => [
            'ip' => ['max' => 3, 'minutes' => 10],
            'phone' => ['max' => 2, 'minutes' => 60],
        ],
        'duplicate_hours' => 24,
    ],

    // Tracking lookups allowed per visitor, right or wrong.
    'tracking_limit' => ['max' => 10, 'minutes' => 10],

    // Used until the admin saves the settings page for the first time.
    'defaults' => [
        'book_price' => 1500,
        'delivery_mode' => 'fixed',
        'delivery_charge' => 200,
        'meta_pixel_id' => '',
    ],

];
