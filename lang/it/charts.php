<?php

declare(strict_types=1);

return [
    'fields' => [
        'id' => ['label' => 'ID'],
        'title' => ['label' => 'title'],
        'type' => ['label' => 'Tipo'],
        'created_at' => ['label' => 'created_at'],
        'group_by' => ['label' => 'Raggruppa per'],
        'sort_by' => ['label' => 'Ordina per'],
        'width' => ['label' => 'Larghezza'],
        'height' => ['label' => 'Altezza'],
        'font_family' => ['label' => 'Famiglia font'],
        'font_style' => ['label' => 'Stile font'],
        'font_size' => ['label' => 'Dimensione font'],
    ],
    'actions' => [
        'create' => ['label' => 'create', 'icon' => 'create', 'tooltip' => 'create'],
        'layout' => ['label' => 'layout', 'icon' => 'layout', 'tooltip' => 'layout'],
        'view' => ['label' => 'view', 'icon' => 'view', 'tooltip' => 'view'],
        'edit' => ['label' => 'edit', 'icon' => 'edit', 'tooltip' => 'edit'],
        'delete' => ['label' => 'delete', 'icon' => 'delete', 'tooltip' => 'delete'],
    ],
];
