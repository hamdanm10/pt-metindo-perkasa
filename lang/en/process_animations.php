<?php

declare(strict_types=1);

return [
    'title' => 'Animation descriptions',
    'description' => 'The animations of the process steps are fixed, but what is said about each one is yours to write. The text shows under the animation on the process page of the website when a step has no description of its own, and beside the animation when you choose it in the process form.',
    'edit' => 'Edit',
    'edit_title' => 'Edit animation description',
    'form_description' => 'Describe in a short sentence what this animation shows, in each language.',
    'actions' => 'Actions',
    'language_filled' => 'has a text',
    'language_empty' => 'no text yet',
    'fields' => [
        'title' => 'Title',
        'animation' => 'Animation',
        'description' => 'Description',
        'languages' => 'Languages',
    ],
    'hints' => [
        'title' => 'The name of this animation in the list and in the dropdown of the process form. Shown in the dashboard only, so only the two dashboard languages. The English title is required, Indonesian falls back to it.',
        'description' => 'Write each language yourself, up to 200 characters. The English text is required. A language left empty shows the English text.',
    ],
    'messages' => [
        'updated' => 'Description saved.',
    ],
];
