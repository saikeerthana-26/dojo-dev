<?php
// inc/cpt.php
if (!defined('ABSPATH')) exit;

add_action('init', function () {
  register_post_type('dojo_class', [
    'label' => 'Classes',
    'public' => true,
    'show_in_rest' => true,
    'supports' => ['title', 'editor'],
    'menu_icon' => 'dashicons-welcome-learn-more'
  ]);

  register_post_type('dojo_student', [
    'label' => 'Students',
    'public' => false,
    'show_ui' => true,
    'show_in_rest' => true,
    'supports' => ['title'],
    'menu_icon' => 'dashicons-groups'
  ]);

  register_post_meta('dojo_student', 'belt_rank', [
    'type' => 'string',
    'single' => true,
    'show_in_rest' => true,
    'sanitize_callback' => 'sanitize_text_field',
    'auth_callback' => function() { return current_user_can('edit_posts'); },
  ]);
});
