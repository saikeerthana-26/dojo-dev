<?php
// inc/db.php
if (!defined('ABSPATH')) exit;

function dojo_attendance_add($student_id, $class_id) {
  global $wpdb;
  $table = $wpdb->prefix . 'dojo_attendance';
  return $wpdb->query(
    $wpdb->prepare(
      "INSERT INTO $table (student_id, class_id, attended_at, source_ip)
       VALUES (%d, %d, %s, %s)",
      $student_id,
      $class_id,
      current_time('mysql', true),
      isset($_SERVER['REMOTE_ADDR']) ? sanitize_text_field($_SERVER['REMOTE_ADDR']) : null
    )
  );
}
