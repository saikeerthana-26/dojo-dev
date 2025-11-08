<?php
// inc/webhook.php
if (!defined('ABSPATH')) exit;

function dojo_push_webhook($student_id, $class_id){
  $endpoint = rtrim(get_option('dojo_webhook_url', ''), '/');
  if (!$endpoint) return;

  $body = [
    'student_id' => (int)$student_id,
    'class_id'   => (int)$class_id,
    'site'       => home_url(),
    'timestamp'  => current_time('mysql', true),
  ];

  $resp = wp_remote_post($endpoint, [
    'headers' => ['Content-Type' => 'application/json'],
    'body'    => wp_json_encode($body),
    'timeout' => 8,
  ]);

  if (is_wp_error($resp)) {
    error_log('[Dojo Lite] Webhook error: ' . $resp->get_error_message());
  }
}
