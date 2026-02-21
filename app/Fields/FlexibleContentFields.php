<?php

namespace App\Fields;

class FlexibleContentFields
{
    public static function register(): void
    {
        if (! function_exists('acf_add_local_field_group')) {
            return;
        }

        acf_add_local_field_group([
            'key' => 'group_page_builder',
            'title' => 'Page Builder',
            'fields' => [
                [
                    'key' => 'field_page_sections',
                    'label' => 'Sections',
                    'name' => 'page_sections',
                    'type' => 'flexible_content',
                    'button_label' => 'Add Section',
                    'layouts' => [
                        static::heroLayout(),
                        static::servicesLayout(),
                        static::featuresLayout(),
                        static::statsLayout(),
                        static::testimonialsLayout(),
                        static::ctaLayout(),
                        static::faqLayout(),
                        static::teamLayout(),
                        static::logoCloudLayout(),
                        static::contentLayout(),
                    ],
                ],
            ],
            'location' => [
                [
                    [
                        'param' => 'page_template',
                        'operator' => '==',
                        'value' => 'template-builder.blade.php',
                    ],
                ],
            ],
            'hide_on_screen' => [
                'the_content',
            ],
        ]);
    }

    protected static function heroLayout(): array
    {
        return [
            'key' => 'layout_hero',
            'name' => 'hero',
            'label' => 'Hero',
            'display' => 'block',
            'sub_fields' => [
                [
                    'key' => 'field_hero_eyebrow',
                    'label' => 'Eyebrow Text',
                    'name' => 'eyebrow',
                    'type' => 'text',
                    'instructions' => 'Small text above the headline.',
                ],
                [
                    'key' => 'field_hero_headline',
                    'label' => 'Headline',
                    'name' => 'headline',
                    'type' => 'text',
                    'required' => 1,
                ],
                [
                    'key' => 'field_hero_description',
                    'label' => 'Description',
                    'name' => 'description',
                    'type' => 'textarea',
                    'rows' => 3,
                ],
                [
                    'key' => 'field_hero_primary_cta',
                    'label' => 'Primary CTA',
                    'name' => 'primary_cta',
                    'type' => 'link',
                ],
                [
                    'key' => 'field_hero_secondary_cta',
                    'label' => 'Secondary CTA',
                    'name' => 'secondary_cta',
                    'type' => 'link',
                ],
                [
                    'key' => 'field_hero_image',
                    'label' => 'Hero Image',
                    'name' => 'image',
                    'type' => 'image',
                    'return_format' => 'array',
                    'preview_size' => 'large',
                ],
                [
                    'key' => 'field_hero_style',
                    'label' => 'Style',
                    'name' => 'style',
                    'type' => 'select',
                    'choices' => [
                        'gradient' => 'Gradient Background',
                        'image' => 'Background Image',
                        'split' => 'Split (Content + Image)',
                    ],
                    'default_value' => 'gradient',
                ],
            ],
        ];
    }

    protected static function servicesLayout(): array
    {
        return [
            'key' => 'layout_services',
            'name' => 'services',
            'label' => 'Services',
            'display' => 'block',
            'sub_fields' => [
                [
                    'key' => 'field_services_eyebrow',
                    'label' => 'Eyebrow Text',
                    'name' => 'eyebrow',
                    'type' => 'text',
                ],
                [
                    'key' => 'field_services_headline',
                    'label' => 'Headline',
                    'name' => 'headline',
                    'type' => 'text',
                ],
                [
                    'key' => 'field_services_description',
                    'label' => 'Description',
                    'name' => 'description',
                    'type' => 'textarea',
                    'rows' => 2,
                ],
                [
                    'key' => 'field_services_items',
                    'label' => 'Services',
                    'name' => 'items',
                    'type' => 'repeater',
                    'layout' => 'block',
                    'min' => 1,
                    'max' => 6,
                    'sub_fields' => [
                        [
                            'key' => 'field_service_icon',
                            'label' => 'Icon',
                            'name' => 'icon',
                            'type' => 'select',
                            'choices' => [
                                'brain' => 'Brain / AI',
                                'chart' => 'Chart / Analytics',
                                'shield' => 'Shield / Security',
                                'code' => 'Code / Development',
                                'cloud' => 'Cloud / Infrastructure',
                                'cog' => 'Cog / Automation',
                                'lightning' => 'Lightning / Speed',
                                'lock' => 'Lock / Privacy',
                                'globe' => 'Globe / Global',
                                'cpu' => 'CPU / Processing',
                                'database' => 'Database / Data',
                                'zap' => 'Zap / Integration',
                            ],
                            'default_value' => 'brain',
                        ],
                        [
                            'key' => 'field_service_title',
                            'label' => 'Title',
                            'name' => 'title',
                            'type' => 'text',
                            'required' => 1,
                        ],
                        [
                            'key' => 'field_service_description',
                            'label' => 'Description',
                            'name' => 'description',
                            'type' => 'textarea',
                            'rows' => 2,
                        ],
                        [
                            'key' => 'field_service_link',
                            'label' => 'Link',
                            'name' => 'link',
                            'type' => 'link',
                        ],
                    ],
                ],
            ],
        ];
    }

    protected static function featuresLayout(): array
    {
        return [
            'key' => 'layout_features',
            'name' => 'features',
            'label' => 'Features',
            'display' => 'block',
            'sub_fields' => [
                [
                    'key' => 'field_features_eyebrow',
                    'label' => 'Eyebrow Text',
                    'name' => 'eyebrow',
                    'type' => 'text',
                ],
                [
                    'key' => 'field_features_headline',
                    'label' => 'Headline',
                    'name' => 'headline',
                    'type' => 'text',
                ],
                [
                    'key' => 'field_features_description',
                    'label' => 'Description',
                    'name' => 'description',
                    'type' => 'textarea',
                    'rows' => 2,
                ],
                [
                    'key' => 'field_features_image',
                    'label' => 'Feature Image',
                    'name' => 'image',
                    'type' => 'image',
                    'return_format' => 'array',
                    'preview_size' => 'large',
                ],
                [
                    'key' => 'field_features_image_position',
                    'label' => 'Image Position',
                    'name' => 'image_position',
                    'type' => 'select',
                    'choices' => [
                        'left' => 'Left',
                        'right' => 'Right',
                    ],
                    'default_value' => 'right',
                ],
                [
                    'key' => 'field_features_items',
                    'label' => 'Features',
                    'name' => 'items',
                    'type' => 'repeater',
                    'layout' => 'block',
                    'min' => 1,
                    'max' => 8,
                    'sub_fields' => [
                        [
                            'key' => 'field_feature_title',
                            'label' => 'Title',
                            'name' => 'title',
                            'type' => 'text',
                            'required' => 1,
                        ],
                        [
                            'key' => 'field_feature_description',
                            'label' => 'Description',
                            'name' => 'description',
                            'type' => 'textarea',
                            'rows' => 2,
                        ],
                    ],
                ],
                [
                    'key' => 'field_features_cta',
                    'label' => 'CTA Link',
                    'name' => 'cta',
                    'type' => 'link',
                ],
            ],
        ];
    }

    protected static function statsLayout(): array
    {
        return [
            'key' => 'layout_stats',
            'name' => 'stats',
            'label' => 'Stats / Numbers',
            'display' => 'block',
            'sub_fields' => [
                [
                    'key' => 'field_stats_eyebrow',
                    'label' => 'Eyebrow Text',
                    'name' => 'eyebrow',
                    'type' => 'text',
                ],
                [
                    'key' => 'field_stats_headline',
                    'label' => 'Headline',
                    'name' => 'headline',
                    'type' => 'text',
                ],
                [
                    'key' => 'field_stats_style',
                    'label' => 'Style',
                    'name' => 'style',
                    'type' => 'select',
                    'choices' => [
                        'light' => 'Light Background',
                        'dark' => 'Dark Background',
                        'gradient' => 'Gradient Background',
                    ],
                    'default_value' => 'dark',
                ],
                [
                    'key' => 'field_stats_items',
                    'label' => 'Stats',
                    'name' => 'items',
                    'type' => 'repeater',
                    'layout' => 'table',
                    'min' => 2,
                    'max' => 6,
                    'sub_fields' => [
                        [
                            'key' => 'field_stat_number',
                            'label' => 'Number',
                            'name' => 'number',
                            'type' => 'text',
                            'required' => 1,
                            'instructions' => 'e.g. 99.9%, 500+, 10M',
                        ],
                        [
                            'key' => 'field_stat_label',
                            'label' => 'Label',
                            'name' => 'label',
                            'type' => 'text',
                            'required' => 1,
                        ],
                        [
                            'key' => 'field_stat_description',
                            'label' => 'Description',
                            'name' => 'description',
                            'type' => 'text',
                        ],
                    ],
                ],
            ],
        ];
    }

    protected static function testimonialsLayout(): array
    {
        return [
            'key' => 'layout_testimonials',
            'name' => 'testimonials',
            'label' => 'Testimonials',
            'display' => 'block',
            'sub_fields' => [
                [
                    'key' => 'field_testimonials_eyebrow',
                    'label' => 'Eyebrow Text',
                    'name' => 'eyebrow',
                    'type' => 'text',
                ],
                [
                    'key' => 'field_testimonials_headline',
                    'label' => 'Headline',
                    'name' => 'headline',
                    'type' => 'text',
                ],
                [
                    'key' => 'field_testimonials_items',
                    'label' => 'Testimonials',
                    'name' => 'items',
                    'type' => 'repeater',
                    'layout' => 'block',
                    'min' => 1,
                    'max' => 12,
                    'sub_fields' => [
                        [
                            'key' => 'field_testimonial_quote',
                            'label' => 'Quote',
                            'name' => 'quote',
                            'type' => 'textarea',
                            'rows' => 3,
                            'required' => 1,
                        ],
                        [
                            'key' => 'field_testimonial_author',
                            'label' => 'Author Name',
                            'name' => 'author',
                            'type' => 'text',
                            'required' => 1,
                        ],
                        [
                            'key' => 'field_testimonial_role',
                            'label' => 'Author Role',
                            'name' => 'role',
                            'type' => 'text',
                        ],
                        [
                            'key' => 'field_testimonial_company',
                            'label' => 'Company',
                            'name' => 'company',
                            'type' => 'text',
                        ],
                        [
                            'key' => 'field_testimonial_avatar',
                            'label' => 'Avatar',
                            'name' => 'avatar',
                            'type' => 'image',
                            'return_format' => 'array',
                            'preview_size' => 'thumbnail',
                        ],
                        [
                            'key' => 'field_testimonial_rating',
                            'label' => 'Rating',
                            'name' => 'rating',
                            'type' => 'number',
                            'min' => 1,
                            'max' => 5,
                            'default_value' => 5,
                        ],
                    ],
                ],
            ],
        ];
    }

    protected static function ctaLayout(): array
    {
        return [
            'key' => 'layout_cta',
            'name' => 'cta',
            'label' => 'Call to Action',
            'display' => 'block',
            'sub_fields' => [
                [
                    'key' => 'field_cta_headline',
                    'label' => 'Headline',
                    'name' => 'headline',
                    'type' => 'text',
                    'required' => 1,
                ],
                [
                    'key' => 'field_cta_description',
                    'label' => 'Description',
                    'name' => 'description',
                    'type' => 'textarea',
                    'rows' => 2,
                ],
                [
                    'key' => 'field_cta_primary',
                    'label' => 'Primary Button',
                    'name' => 'primary_cta',
                    'type' => 'link',
                ],
                [
                    'key' => 'field_cta_secondary',
                    'label' => 'Secondary Button',
                    'name' => 'secondary_cta',
                    'type' => 'link',
                ],
                [
                    'key' => 'field_cta_style',
                    'label' => 'Style',
                    'name' => 'style',
                    'type' => 'select',
                    'choices' => [
                        'gradient' => 'Gradient',
                        'dark' => 'Dark',
                        'light' => 'Light with Border',
                    ],
                    'default_value' => 'gradient',
                ],
            ],
        ];
    }

    protected static function faqLayout(): array
    {
        return [
            'key' => 'layout_faq',
            'name' => 'faq',
            'label' => 'FAQ',
            'display' => 'block',
            'sub_fields' => [
                [
                    'key' => 'field_faq_eyebrow',
                    'label' => 'Eyebrow Text',
                    'name' => 'eyebrow',
                    'type' => 'text',
                ],
                [
                    'key' => 'field_faq_headline',
                    'label' => 'Headline',
                    'name' => 'headline',
                    'type' => 'text',
                ],
                [
                    'key' => 'field_faq_description',
                    'label' => 'Description',
                    'name' => 'description',
                    'type' => 'textarea',
                    'rows' => 2,
                ],
                [
                    'key' => 'field_faq_items',
                    'label' => 'FAQs',
                    'name' => 'items',
                    'type' => 'repeater',
                    'layout' => 'block',
                    'min' => 1,
                    'sub_fields' => [
                        [
                            'key' => 'field_faq_question',
                            'label' => 'Question',
                            'name' => 'question',
                            'type' => 'text',
                            'required' => 1,
                        ],
                        [
                            'key' => 'field_faq_answer',
                            'label' => 'Answer',
                            'name' => 'answer',
                            'type' => 'wysiwyg',
                            'toolbar' => 'basic',
                            'media_upload' => 0,
                            'required' => 1,
                        ],
                    ],
                ],
            ],
        ];
    }

    protected static function teamLayout(): array
    {
        return [
            'key' => 'layout_team',
            'name' => 'team',
            'label' => 'Team',
            'display' => 'block',
            'sub_fields' => [
                [
                    'key' => 'field_team_eyebrow',
                    'label' => 'Eyebrow Text',
                    'name' => 'eyebrow',
                    'type' => 'text',
                ],
                [
                    'key' => 'field_team_headline',
                    'label' => 'Headline',
                    'name' => 'headline',
                    'type' => 'text',
                ],
                [
                    'key' => 'field_team_description',
                    'label' => 'Description',
                    'name' => 'description',
                    'type' => 'textarea',
                    'rows' => 2,
                ],
                [
                    'key' => 'field_team_members',
                    'label' => 'Team Members',
                    'name' => 'members',
                    'type' => 'repeater',
                    'layout' => 'block',
                    'min' => 1,
                    'sub_fields' => [
                        [
                            'key' => 'field_member_photo',
                            'label' => 'Photo',
                            'name' => 'photo',
                            'type' => 'image',
                            'return_format' => 'array',
                            'preview_size' => 'medium',
                        ],
                        [
                            'key' => 'field_member_name',
                            'label' => 'Name',
                            'name' => 'name',
                            'type' => 'text',
                            'required' => 1,
                        ],
                        [
                            'key' => 'field_member_role',
                            'label' => 'Role',
                            'name' => 'role',
                            'type' => 'text',
                        ],
                        [
                            'key' => 'field_member_bio',
                            'label' => 'Bio',
                            'name' => 'bio',
                            'type' => 'textarea',
                            'rows' => 2,
                        ],
                        [
                            'key' => 'field_member_linkedin',
                            'label' => 'LinkedIn URL',
                            'name' => 'linkedin',
                            'type' => 'url',
                        ],
                        [
                            'key' => 'field_member_twitter',
                            'label' => 'X (Twitter) URL',
                            'name' => 'twitter',
                            'type' => 'url',
                        ],
                    ],
                ],
            ],
        ];
    }

    protected static function logoCloudLayout(): array
    {
        return [
            'key' => 'layout_logo_cloud',
            'name' => 'logo_cloud',
            'label' => 'Logo Cloud / Partners',
            'display' => 'block',
            'sub_fields' => [
                [
                    'key' => 'field_logos_eyebrow',
                    'label' => 'Eyebrow Text',
                    'name' => 'eyebrow',
                    'type' => 'text',
                ],
                [
                    'key' => 'field_logos_headline',
                    'label' => 'Headline',
                    'name' => 'headline',
                    'type' => 'text',
                ],
                [
                    'key' => 'field_logos_items',
                    'label' => 'Logos',
                    'name' => 'items',
                    'type' => 'repeater',
                    'layout' => 'table',
                    'min' => 1,
                    'sub_fields' => [
                        [
                            'key' => 'field_logo_image',
                            'label' => 'Logo',
                            'name' => 'logo',
                            'type' => 'image',
                            'return_format' => 'array',
                            'preview_size' => 'medium',
                        ],
                        [
                            'key' => 'field_logo_name',
                            'label' => 'Company Name',
                            'name' => 'name',
                            'type' => 'text',
                        ],
                        [
                            'key' => 'field_logo_url',
                            'label' => 'URL',
                            'name' => 'url',
                            'type' => 'url',
                        ],
                    ],
                ],
            ],
        ];
    }

    protected static function contentLayout(): array
    {
        return [
            'key' => 'layout_content',
            'name' => 'content_block',
            'label' => 'Content Block',
            'display' => 'block',
            'sub_fields' => [
                [
                    'key' => 'field_content_block',
                    'label' => 'Content',
                    'name' => 'content',
                    'type' => 'wysiwyg',
                    'toolbar' => 'full',
                    'media_upload' => 1,
                ],
                [
                    'key' => 'field_content_width',
                    'label' => 'Content Width',
                    'name' => 'width',
                    'type' => 'select',
                    'choices' => [
                        'narrow' => 'Narrow (prose)',
                        'default' => 'Default',
                        'wide' => 'Wide',
                        'full' => 'Full Width',
                    ],
                    'default_value' => 'default',
                ],
                [
                    'key' => 'field_content_bg',
                    'label' => 'Background',
                    'name' => 'background',
                    'type' => 'select',
                    'choices' => [
                        'white' => 'White',
                        'light' => 'Light Gray',
                        'dark' => 'Dark',
                    ],
                    'default_value' => 'white',
                ],
            ],
        ];
    }
}
