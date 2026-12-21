<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| Landing Texts the Admin Can Change
|--------------------------------------------------------------------------
|
| One entry per admin page, and in it the fields of that page in the order the form shows them. Nothing outside this
| list is saved. A field has:
|
|   type         text, textarea, email, or url
|   translatable true for one value per landing language, false for one value in all of them
|   max          the longest text, in characters
|   default      the config key read when the admin has set nothing (the text the site had before this list existed)
|
| A language the admin leaves empty shows the English value, and then the default. See docs/landing/content/overview.md.
|
*/

return [

    'pages' => [

        'company' => [
            'fields' => [
                'contact.email' => ['type' => 'email', 'translatable' => false, 'max' => 150, 'default' => 'landing.contact.email'],
                'contact.address' => ['type' => 'textarea', 'translatable' => true, 'max' => 300, 'default' => 'landing.contact.address'],
                'contact.hours' => ['type' => 'text', 'translatable' => true, 'max' => 150, 'default' => 'landing.contact.hours'],
                'intro.video_id' => ['type' => 'text', 'translatable' => false, 'max' => 40, 'default' => 'landing.intro_video_id'],
            ],
        ],

    ],

];
