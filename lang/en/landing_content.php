<?php

declare(strict_types=1);

return [
    'pages' => [
        'company' => [
            'title' => 'Company data',
            'description' => 'The email, address, opening hours and intro video shown across the website. A field left empty shows the text the website already had.',
        ],
        'home' => [
            'title' => 'Home page',
            'description' => 'The headings and texts of the home page and of the call to action at the bottom of most pages. A field left empty shows the text the website already had, which you see in grey inside the field.',
        ],
    ],
    'labels' => [
        'heading' => 'Heading',
        'small_heading' => 'Small heading',
        'paragraph' => 'Paragraph',
        'bubble1' => 'Speech bubble 1',
        'bubble2' => 'Speech bubble 2',
        'bubble3' => 'Speech bubble 3',
        'line1' => 'Headline, line 1',
        'line2' => 'Headline, line 2',
        'line3' => 'Headline, line 3',
        'photo_celebration' => 'Team photo 1 (celebration)',
        'photo_teamwork' => 'Team photo 2 (teamwork)',
        'photo_togetherness' => 'Team photo 3 (togetherness)',
        'photo_video' => 'Cover of the intro video',
        'photo_about_company' => 'About page: the company photo',
        'photo_about_facilities' => 'About page: the facilities photo',
        'photo_label_celebration' => 'Photo 1, label',
        'photo_caption_celebration' => 'Photo 1, caption',
        'photo_label_teamwork' => 'Photo 2, label',
        'photo_caption_teamwork' => 'Photo 2, caption',
        'photo_label_togetherness' => 'Photo 3, label',
        'photo_caption_togetherness' => 'Photo 3, caption',
    ],
    'sections' => [
        'hero' => 'Top of the page (hero)',
        'ecommerce' => 'E-commerce window',
        'video' => 'Intro video',
        'catalog' => 'Processes',
        'services' => 'Services',
        'clients' => 'Clients and partners',
        'gallery' => 'Team photos',
        'articles' => 'Articles',
        'about' => 'About',
        'cta' => 'Call to action (bottom of most pages)',
        'photos' => [
            'title' => 'Photos',
            'description' => 'The photos of the team gallery, the cover of the intro video and the About page. Until you upload one, the website shows its own photo for that place.',
        ],
    ],
    'photo_current' => 'Current photo. Choose a file only to replace it.',
    'photo_default' => 'The website shows its own photo here until you upload one.',
    'photo_will_remove' => 'The photo is removed when you save, and the website shows its own photo again.',
    'photo_remove' => 'Use the website\'s own photo again',
    'per_language' => 'Text per language',
    'fields' => [
        'contact_email' => 'Email',
        'contact_address' => 'Address',
        'contact_hours' => 'Opening hours',
        'intro_video_id' => 'Intro video (YouTube ID)',
    ],
    'hints' => [
        'photo' => 'JPG, PNG or WebP up to 4 MB. Wide photos (16:9) work best. It is scaled down to fit 1920 px.',
        'photo_remove' => 'Deletes the uploaded photo when you save.',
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
