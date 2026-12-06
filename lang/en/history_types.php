<?php

declare(strict_types=1);

return [
    'title' => 'History types',
    'description' => 'The types a history record can have, such as Visit or Product shortcoming. They appear, in this order, in the form and the filter of the history pages.',
    'create' => 'Add type',
    'create_title' => 'Add history type',
    'create_description' => 'Add a type that history records can be filed under.',
    'edit_title' => 'Edit history type',
    'edit_description' => 'Change the name of the type. Records already using it keep it.',
    'edit' => 'Edit',
    'move_up' => 'Up',
    'move_down' => 'Down',
    'delete' => 'Delete',
    'confirm_delete' => 'Delete this type? This cannot be undone.',
    'actions' => 'Actions',
    'empty' => 'No types yet. History records cannot be added until there is at least one type.',
    'save' => 'Save',
    'cancel' => 'Cancel',
    'fields' => [
        'name_en' => 'Name (English)',
        'name_id' => 'Name (Indonesian)',
        'records' => 'Records',
    ],
    'hints' => [
        'name_id' => 'Optional. Shown when the dashboard is in Indonesian; without it the English name is shown.',
    ],
    'messages' => [
        'created' => 'Type added.',
        'updated' => 'Changes saved.',
        'deleted' => 'Type deleted.',
        'in_use' => 'This type is used by history records, so it cannot be deleted. Change those records first.',
    ],
];
