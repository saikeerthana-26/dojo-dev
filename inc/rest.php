<?php
// inc/rest.php
if (!defined('ABSPATH')) exit;

add_action('rest_api_init', function () {
  register_rest_route('dojo/v1', '/checkin', [
    'methods'  => 'POST',
    'permission_callback' => function($req){
      $token = get_option('dojo_rest_token', '');
      $auth  = $req->get_header('authorization') ?? '';
      return hash_equals('Bearer ' . $token, $auth);
    },
    'callback' => function($req) {
      $student = absint($req['student_id']);
      $class   = absint($req['class_id']);
      if (!$student || !$class) {
        return new WP_Error('bad_request', 'student_id and class_id required', ['status'=>400]);
      }
      dojo_attendance_add($student, $class);
      return ['ok' => true];
    }
  ]);
});
