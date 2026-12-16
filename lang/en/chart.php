<?php

declare(strict_types=1);

return [
    'fields' => [
        'id' => [
            'label' => 'ID',
        ],
        'type' => [
            'label' => 'Type',
        ],
        'group_by' => [
            'label' => 'Group By',
        ],
        'sort_by' => [
            'label' => 'Sort By',
        ],
        'width' => [
            'label' => 'Width',
        ],
        'height' => [
            'label' => 'Height',
        ],
        'font_family' => [
            'label' => 'Font Family',
        ],
        'font_style' => [
            'label' => 'Font Style',
        ],
        'font_size' => [
            'label' => 'Font Size',
        ],
        'font_weight' => [
            'label' => 'Font Weight',
        ],
        'font_color' => [
            'label' => 'Font Color',
        ],
        'background_color' => [
            'label' => 'Background Color',
        ],
        'background_opacity' => [
            'label' => 'Background Opacity',
        ],
        'border_color' => [
            'label' => 'Border Color',
        ],
        'border_width' => [
            'label' => 'Border Width',
        ],
        'border_radius' => [
            'label' => 'Border Radius',
        ],
        'padding' => [
            'label' => 'Padding',
        ],
        'margin' => [
            'label' => 'Margin',
        ],
        'tooltip' => [
            'label' => 'Tooltip',
        ],
        'legend' => [
            'label' => 'Legend',
        ],
        'legend_position' => [
            'label' => 'Legend Position',
        ],
        'legend_align' => [
            'label' => 'Legend Align',
        ],
        'legend_valign' => [
            'label' => 'Legend Vertical Align',
        ],
        'legend_font_family' => [
            'label' => 'Legend Font Family',
        ],
        'legend_font_style' => [
            'label' => 'Legend Font Style',
        ],
        'legend_font_size' => [
            'label' => 'Legend Font Size',
        ],
        'legend_font_weight' => [
            'label' => 'Legend Font Weight',
        ],
        'legend_font_color' => [
            'label' => 'Legend Font Color',
        ],
        'legend_background_color' => [
            'label' => 'Legend Background Color',
        ],
        'legend_background_opacity' => [
            'label' => 'Legend Background Opacity',
        ],
        'legend_border_color' => [
            'label' => 'Legend Border Color',
        ],
        'legend_border_width' => [
            'label' => 'Legend Border Width',
        ],
        'legend_border_radius' => [
            'label' => 'Legend Border Radius',
        ],
        'legend_padding' => [
            'label' => 'Legend Padding',
        ],
        'legend_margin' => [
            'label' => 'Legend Margin',
        ],
        'show_box' => [
            'label' => 'Show Box',
        ],
        'list_color' => [
            'label' => 'Chart colours',
            'placeholder' => '#d60021, #2563eb',
            'helper_text' => 'One or more colours separated by commas, hexadecimal or CSS colour names (e.g. darkgreen,darkgray). Empty: default colours.',
        ],
        'trasparency' => [
            'label' => 'Trasparency',
        ],
        'transparency' => [
            'label' => 'Transparency',
        ],
    ],
    'validation' => [
        'list_color' => [
            'format' => 'Chart colours must be hexadecimal colours (#rgb, #rrggbb or #rrggbbaa) or CSS colour names, separated by commas: invalid ":entries".',
            'too_long' => 'The chart colour list is too long: at most :max characters.',
        ],
    ],
    'navigation' => [
        'sort' => '20',
        'icon' => 'heroicon-o-cog',
    ],
];
