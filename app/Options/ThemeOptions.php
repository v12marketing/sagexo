<?php

namespace App\Options;

class ThemeOptions
{
    public static function register(): void
    {
        if (! function_exists('acf_add_options_page')) {
            return;
        }

        acf_add_options_page([
            'page_title' => 'V12 AI Theme Settings',
            'menu_title' => 'V12 Settings',
            'menu_slug' => 'v12-theme-settings',
            'capability' => 'edit_posts',
            'redirect' => false,
            'icon_url' => 'dashicons-admin-generic',
            'position' => 2,
        ]);

        acf_add_options_sub_page([
            'page_title' => 'Header Settings',
            'menu_title' => 'Header',
            'parent_slug' => 'v12-theme-settings',
        ]);

        acf_add_options_sub_page([
            'page_title' => 'Footer Settings',
            'menu_title' => 'Footer',
            'parent_slug' => 'v12-theme-settings',
        ]);

        acf_add_options_sub_page([
            'page_title' => 'Social Media',
            'menu_title' => 'Social Media',
            'parent_slug' => 'v12-theme-settings',
        ]);
    }
}
