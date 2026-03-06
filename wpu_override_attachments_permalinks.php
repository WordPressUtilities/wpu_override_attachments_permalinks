<?php
/*
Plugin Name: WPU Override Attachments Permalinks
Plugin URI: https://github.com/WordPressUtilities/wpu_override_attachments_permalinks
Description: Ensure attachments have a unique slug
Version: 0.1.0
Author: Darklg
Author URI: https://darklg.me/
License: MIT License
License URI: https://opensource.org/licenses/MIT
*/

/* ----------------------------------------------------------
  Force a unique post slug for attachments
---------------------------------------------------------- */

add_filter('pre_wp_unique_post_slug', function ($override, $slug, $post_id, $post_status, $post_type) {
    if ($post_type === 'attachment') {
        return 'attachment-' . time() . '-' . $post_id;
    }
    return $override;
}, 10, 5);

/* ----------------------------------------------------------
  Clean up existing attachment slugs
---------------------------------------------------------- */

add_action('init', function () {
    $attachments_post_slug_cleaned = get_option('wpu_oap__post_slug_cleaned', false);
    if ($attachments_post_slug_cleaned) {
        return;
    }

    global $wpdb;
    $timestamp = time();
    $wpdb->query("UPDATE {$wpdb->posts} SET post_name = CONCAT('attachment-', {$timestamp}, '-', ID) WHERE post_type = 'attachment' AND post_name NOT LIKE 'attachment-%'");
    update_option('wpu_oap__post_slug_cleaned', true);
});
