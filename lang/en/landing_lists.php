<?php

declare(strict_types=1);

return [
    'status' => 'Status',
    'on' => 'On',
    'off' => 'Off',
    'actions' => 'Actions',
    'edit' => 'Edit',
    'activate' => 'Turn on',
    'deactivate' => 'Turn off',
    'move_up' => 'Up',
    'move_down' => 'Down',
    'delete' => 'Delete',
    'offices' => [
        'title' => 'Offices',
        'description' => 'The offices of the group shown on the maps of the About and Contact pages and in the footer. Only active offices are shown, in this order. Until you add one, the website shows its original list. To hide the list, turn every office off.',
        'create' => 'Add office',
        'create_title' => 'Add office',
        'edit_title' => 'Edit office',
        'form_description' => 'The city is the label on the map pin. The coordinates place the pin on the map of Indonesia.',
        'confirm_delete' => 'Delete this office? It disappears from the website. To hide it for a while, turn it off instead.',
        'empty' => 'No offices yet. The website shows its original list until you add one.',
        'fields' => [
            'city' => 'City',
            'name' => 'Company name',
            'latitude' => 'Latitude',
            'longitude' => 'Longitude',
            'timezone' => 'Time zone',
            'description' => 'Line under the name',
        ],
        'hints' => [
            'city' => 'Shown on the map pin and in the footer, for example Medan.',
            'name' => 'The company or branch name, for example PT Metindo Surface Medan.',
            'latitude' => 'For example 3.5952. South of the equator is negative.',
            'longitude' => 'For example 98.6722.',
            'coordinates' => 'To find them, open the place in Google Maps, right-click the spot and click the numbers at the top of the menu.',
            'description' => 'A short line under the company name, for example the city and what the office does. Optional. A language left empty shows the English text.',
        ],
        'timezones' => [
            'Asia/Jakarta' => 'Western Indonesia Time (WIB)',
            'Asia/Makassar' => 'Central Indonesia Time (WITA)',
            'Asia/Jayapura' => 'Eastern Indonesia Time (WIT)',
        ],
        'messages' => [
            'created' => 'Office added.',
            'updated' => 'Changes saved.',
            'deleted' => 'Office deleted.',
        ],
    ],
    'marketplaces' => [
        'title' => 'Online stores',
        'description' => 'The stores listed in the E-commerce window of the home page. Only active stores are shown, in this order. Until you add one, the website shows its original list. To hide the button, turn every store off.',
        'create' => 'Add store',
        'create_title' => 'Add store',
        'edit_title' => 'Edit store',
        'form_description' => 'The name and the link of the store, and the color of its icon.',
        'confirm_delete' => 'Delete this store? It disappears from the website. To hide it for a while, turn it off instead.',
        'empty' => 'No stores yet. The website shows its original list until you add one.',
        'fields' => [
            'name' => 'Store name',
            'url' => 'Link',
            'color' => 'Icon color',
        ],
        'hints' => [
            'name' => 'For example Tokopedia.',
            'url' => 'The address of your shop. Must start with https://.',
            'color' => 'A color code such as #03ac0e, used for the store icon only.',
        ],
        'messages' => [
            'created' => 'Store added.',
            'updated' => 'Changes saved.',
            'deleted' => 'Store deleted.',
        ],
    ],
];
