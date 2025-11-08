<?php
// uninstall.php
if (!defined('WP_UNINSTALL_PLUGIN')) exit;

global $wpdb;
$table = $wpdb->prefix . 'dojo_attendance';
$wpdb->query("DROP TABLE IF EXISTS $table");

delete_option('dojo_webhook_url');
delete_option('dojo_rest_token');
