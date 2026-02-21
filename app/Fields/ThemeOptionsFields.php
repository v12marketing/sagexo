<?php

namespace App\Fields;

class ThemeOptionsFields
{
    public static function register(): void
    {
        if (! function_exists('acf_add_local_field_group')) {
            return;
        }

        // Header Settings
        acf_add_local_field_group([
            'key' => 'group_header_settings',
            'title' => 'Header Settings',
            'fields' => [
                [
                    'key' => 'field_header_logo',
                    'label' => 'Logo',
                    'name' => 'header_logo',
                    'type' => 'image',
                    'return_format' => 'array',
                    'preview_size' => 'medium',
                ],
                [
                    'key' => 'field_header_logo_light',
                    'label' => 'Logo (Light Version)',
                    'name' => 'header_logo_light',
                    'type' => 'image',
                    'return_format' => 'array',
                    'preview_size' => 'medium',
                    'instructions' => 'Used on dark/transparent header backgrounds.',
                ],
                [
                    'key' => 'field_header_cta_text',
                    'label' => 'CTA Button Text',
                    'name' => 'header_cta_text',
                    'type' => 'text',
                    'default_value' => 'Get Started',
                ],
                [
                    'key' => 'field_header_cta_link',
                    'label' => 'CTA Button Link',
                    'name' => 'header_cta_link',
                    'type' => 'link',
                ],
                [
                    'key' => 'field_header_enable_topbar',
                    'label' => 'Enable Top Bar',
                    'name' => 'header_enable_topbar',
                    'type' => 'true_false',
                    'default_value' => 0,
                    'ui' => 1,
                ],
                [
                    'key' => 'field_header_topbar_text',
                    'label' => 'Top Bar Text',
                    'name' => 'header_topbar_text',
                    'type' => 'text',
                    'conditional_logic' => [
                        [
                            [
                                'field' => 'field_header_enable_topbar',
                                'operator' => '==',
                                'value' => '1',
                            ],
                        ],
                    ],
                ],
            ],
            'location' => [
                [
                    [
                        'param' => 'options_page',
                        'operator' => '==',
                        'value' => 'acf-options-header',
                    ],
                ],
            ],
        ]);

        // Footer Settings
        acf_add_local_field_group([
            'key' => 'group_footer_settings',
            'title' => 'Footer Settings',
            'fields' => [
                [
                    'key' => 'field_footer_logo',
                    'label' => 'Footer Logo',
                    'name' => 'footer_logo',
                    'type' => 'image',
                    'return_format' => 'array',
                    'preview_size' => 'medium',
                ],
                [
                    'key' => 'field_footer_description',
                    'label' => 'Footer Description',
                    'name' => 'footer_description',
                    'type' => 'textarea',
                    'rows' => 3,
                    'default_value' => 'Empowering businesses with next-generation AI solutions.',
                ],
                [
                    'key' => 'field_footer_columns',
                    'label' => 'Footer Link Columns',
                    'name' => 'footer_columns',
                    'type' => 'repeater',
                    'layout' => 'block',
                    'min' => 1,
                    'max' => 4,
                    'sub_fields' => [
                        [
                            'key' => 'field_footer_col_title',
                            'label' => 'Column Title',
                            'name' => 'title',
                            'type' => 'text',
                        ],
                        [
                            'key' => 'field_footer_col_links',
                            'label' => 'Links',
                            'name' => 'links',
                            'type' => 'repeater',
                            'layout' => 'table',
                            'sub_fields' => [
                                [
                                    'key' => 'field_footer_link',
                                    'label' => 'Link',
                                    'name' => 'link',
                                    'type' => 'link',
                                ],
                            ],
                        ],
                    ],
                ],
                [
                    'key' => 'field_footer_copyright',
                    'label' => 'Copyright Text',
                    'name' => 'footer_copyright',
                    'type' => 'text',
                    'default_value' => '© {year} V12 AI. All rights reserved.',
                    'instructions' => 'Use {year} for dynamic year.',
                ],
                [
                    'key' => 'field_footer_bottom_links',
                    'label' => 'Bottom Links',
                    'name' => 'footer_bottom_links',
                    'type' => 'repeater',
                    'layout' => 'table',
                    'sub_fields' => [
                        [
                            'key' => 'field_footer_bottom_link',
                            'label' => 'Link',
                            'name' => 'link',
                            'type' => 'link',
                        ],
                    ],
                ],
            ],
            'location' => [
                [
                    [
                        'param' => 'options_page',
                        'operator' => '==',
                        'value' => 'acf-options-footer',
                    ],
                ],
            ],
        ]);

        // Social Media Settings
        acf_add_local_field_group([
            'key' => 'group_social_settings',
            'title' => 'Social Media Settings',
            'fields' => [
                [
                    'key' => 'field_social_twitter',
                    'label' => 'X (Twitter)',
                    'name' => 'social_twitter',
                    'type' => 'url',
                ],
                [
                    'key' => 'field_social_linkedin',
                    'label' => 'LinkedIn',
                    'name' => 'social_linkedin',
                    'type' => 'url',
                ],
                [
                    'key' => 'field_social_github',
                    'label' => 'GitHub',
                    'name' => 'social_github',
                    'type' => 'url',
                ],
                [
                    'key' => 'field_social_youtube',
                    'label' => 'YouTube',
                    'name' => 'social_youtube',
                    'type' => 'url',
                ],
                [
                    'key' => 'field_social_facebook',
                    'label' => 'Facebook',
                    'name' => 'social_facebook',
                    'type' => 'url',
                ],
                [
                    'key' => 'field_social_instagram',
                    'label' => 'Instagram',
                    'name' => 'social_instagram',
                    'type' => 'url',
                ],
            ],
            'location' => [
                [
                    [
                        'param' => 'options_page',
                        'operator' => '==',
                        'value' => 'acf-options-social-media',
                    ],
                ],
            ],
        ]);
    }
}
