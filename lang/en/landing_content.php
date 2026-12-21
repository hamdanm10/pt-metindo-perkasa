<?php

declare(strict_types=1);

return [
    'pages' => [
        'company' => [
            'title' => 'Company data',
            'description' => 'The email, address, opening hours and intro video shown across the website. A field left empty shows the text the website already had.',
        ],
    ],
    'per_language' => 'Text per language',
    'fields' => [
        'contact_email' => 'Email',
        'contact_address' => 'Address',
        'contact_hours' => 'Opening hours',
        'intro_video_id' => 'Intro video (YouTube ID)',
    ],
    'hints' => [
        'per_language' => 'Write each language yourself. A language left empty shows the English text.',
        'contact_email' => 'Shown in the footer, the Contact page and the call to action. Leave empty to hide it.',
        'contact_address' => 'Shown in the footer and on the Contact page.',
        'contact_hours' => 'For example Monday to Friday, 08.00 to 17.00.',
        'intro_video_id' => 'The code in the YouTube address, for example dQw4w9WgXcQ. Leave empty to hide the intro video section.',
    ],
    'messages' => [
        'saved' => 'Changes saved.',
    ],
];
