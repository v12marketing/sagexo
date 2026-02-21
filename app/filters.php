<?php

/**
 * Theme filters.
 */

namespace App;

/**
 * Add "…" to the excerpt.
 *
 * @return string
 */
add_filter('excerpt_more', function () {
    return '&hellip;';
});

/**
 * Set custom excerpt length.
 *
 * @return int
 */
add_filter('excerpt_length', function () {
    return 25;
});

/**
 * Add custom body classes.
 *
 * @return array
 */
add_filter('body_class', function (array $classes) {
    if (is_single()) {
        $classes[] = 'single-post';
    }

    if (is_page_template('template-builder.blade.php')) {
        $classes[] = 'page-builder';
    }

    return $classes;
});
