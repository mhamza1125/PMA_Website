<?php

/*
| The book page. The text comes from pma-home-page-design/content.json.
| :title, :delivery_time and the other book facts are filled in from book.php,
| :phone and :whatsapp from config/site.php, prices from /admin/settings.
*/

return [
    'meta' => [
        'title' => ':title: learn Android phone repair at home',
        'description' => 'A step-by-step guide to repairing Android mobile phones. Order online, pay cash when the book reaches you. Delivery all over Pakistan.',
    ],

    'hero' => [
        'headline' => 'Learn to repair Android phones, step by step',
        'sub' => 'A printed guide from Punjab Mobile Academy & Repairing Centre, for beginners, students and new repair shops.',
        'total_price' => 'Total price',
        'checks' => [
            'Pay the courier in cash',
            'No advance payment',
            'We call before we send it',
        ],
        'mobile_note' => 'Pay the courier in cash. No advance payment.',
        'questions' => 'Questions? Call or WhatsApp :phone',
        'image_alt' => 'Cover of the book :title',
    ],

    'cover' => [
        'subtitle' => 'Android phone repair guide',
    ],

    'learn' => [
        'title' => 'What you will learn',
        'topics' => [
            'tools' => 'Tools',
            'opening-phone' => 'Opening a phone',
            'screen' => 'Screens',
            'battery' => 'Batteries',
            'charging' => 'Charging',
            'speaker-mic-camera' => 'Speaker, mic, camera',
            'multimeter' => 'Using a multimeter',
            'software' => 'Software problems',
            'water-damage' => 'Water damage',
        ],
    ],

    'inside' => [
        'title' => 'Look inside the book',
        'caption' => '[SAMPLE PAGE :n]',
        'open' => 'Open larger: :caption',
        'pages' => 'Sample pages',
        'go_to' => 'Show page :n',
    ],

    'videos' => [
        'title' => 'Watch short videos',
        'play' => 'Play video: :title',
        'titles' => [
            'intro' => '[VIDEO TITLE 1]',
            'inside' => '[VIDEO TITLE 2]',
            'sample' => '[VIDEO TITLE 3]',
        ],
    ],

    'steps' => [
        'title' => 'How ordering works',
        'items' => [
            ['You order', 'Fill in the short form.'],
            ['We call you', 'We confirm your order and address.'],
            ['Courier brings the book', 'Delivery time: :delivery_time'],
            ['You pay cash', ':total, paid to the courier.'],
        ],
    ],

    'faq' => [
        'title' => 'Common questions',
        'help' => 'Still not sure? WhatsApp us on :whatsapp.',
        'items' => [
            ['Do I pay anything in advance?', 'No. You pay the courier :total in cash when the book reaches you.'],
            ['How long does delivery take?', ':delivery_time'],
            ['Is the book good for beginners?', 'Yes. It is written for beginners and goes step by step.'],
            ['Do you deliver to my city?', ':delivery_areas'],
            ['What if the book arrives damaged?', ':damaged_policy'],
        ],
    ],
];
