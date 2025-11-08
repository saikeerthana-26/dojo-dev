<?php
/**
 * Plugin Name: Dojo Lite
 * Description: Classes, Students, Attendance + simple AMS-style webhook.
 * Version: 0.1.0
 * Requires PHP: 8.1
 * Requires at least: 6.0
 */

if (!defined('ABSPATH')) exit;

register_activation_hook(__FILE__, function () {
  global $wpdb;
  $table = $wpdb->prefix . 'dojo_attendance';
  $charset = $wpdb->get_charset_collate();
  $sql = "CREATE TABLE IF NOT EXISTS $table (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    student_id BIGINT UNSIGNED NOT NULL,
    class_id BIGINT UNSIGNED NOT NULL,
    attended_at DATETIME NOT NULL,
    source_ip VARCHAR(45) DEFAULT NULL,
    KEY idx_student (student_id),
    KEY idx_class (class_id),
    KEY idx_time (attended_at)
  ) $charset;";
  require_once ABSPATH . 'wp-admin/includes/upgrade.php';
  dbDelta($sql);
});

require_once __DIR__ . '/inc/cpt.php';
require_once __DIR__ . '/inc/db.php';
require_once __DIR__ . '/inc/rest.php';
require_once __DIR__ . '/inc/shortcodes.php';
require_once __DIR__ . '/inc/admin.php';
require_once __DIR__ . '/inc/webhook.php';
