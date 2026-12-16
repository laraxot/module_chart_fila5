<?php

declare(strict_types=1);

return [
    'fields' => [
        'id' => [
            'label' => 'id',
        ],
        'type' => [
            'label' => 'type',
        ],
        'group_by' => [
            'label' => 'group_by',
        ],
        'sort_by' => [
            'label' => 'sort_by',
        ],
        'width' => [
            'label' => 'width',
        ],
        'height' => [
            'label' => 'height',
        ],
        'font_family' => [
            'label' => 'font_family',
        ],
        'font_style' => [
            'label' => 'font_style',
        ],
        'font_size' => [
            'label' => 'font_size',
        ],
        'show_box' => [
            'label' => 'show_box',
        ],
        'list_color' => [
            'label' => 'Diagrammfarben',
            'placeholder' => '#d60021, #2563eb',
            'helper_text' => 'Eine oder mehrere Farben, durch Kommas getrennt, hexadezimal oder CSS-Farbnamen (z. B. darkgreen,darkgray). Leer: Standardfarben.',
        ],
        'trasparency' => [
            'label' => 'trasparency',
        ],
        'transparency' => [
            'label' => 'transparency',
        ],
    ],
    'validation' => [
        'list_color' => [
            'format' => 'Diagrammfarben muessen hexadezimale Farben (#rgb, #rrggbb oder #rrggbbaa) oder CSS-Farbnamen sein, durch Kommas getrennt: ungueltig ":entries".',
            'too_long' => 'Die Liste der Diagrammfarben ist zu lang: hoechstens :max Zeichen.',
        ],
    ],
    'navigation' => [
        'sort' => '20',
        'icon' => 'heroicon-o-cog',
    ],
];
