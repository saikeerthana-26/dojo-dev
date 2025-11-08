<?php
// inc/shortcodes.php
if (!defined('ABSPATH')) exit;

add_shortcode('dojo_schedule', function () {
  $q = new WP_Query([
    'post_type'=>'dojo_class',
    'posts_per_page'=>-1,
    'orderby'=>'title',
    'order'=>'ASC'
  ]);
  ob_start();
  echo '<ul class="dojo-schedule">';
  while($q->have_posts()){ $q->the_post();
    echo '<li><strong>' . esc_html(get_the_title()) . '</strong> — ' . wp_kses_post(get_the_content()) . '</li>';
  }
  wp_reset_postdata();
  echo '</ul>';
  return ob_get_clean();
});

add_shortcode('dojo_checkin', function () {
  if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['dojo_checkin_nonce']) &&
      wp_verify_nonce($_POST['dojo_checkin_nonce'], 'dojo_checkin')) {

    $student = absint($_POST['student_id'] ?? 0);
    $class   = absint($_POST['class_id'] ?? 0);
    if ($student && $class) {
      dojo_attendance_add($student, $class);
      echo '<div class="notice notice-success">Checked in!</div>';
      dojo_push_webhook($student, $class);
    } else {
      echo '<div class="notice notice-error">Missing fields.</div>';
    }
  }

  $students = get_posts(['post_type'=>'dojo_student','numberposts'=>-1,'orderby'=>'title','order'=>'ASC']);
  $classes  = get_posts(['post_type'=>'dojo_class','numberposts'=>-1,'orderby'=>'title','order'=>'ASC']);
  ob_start(); ?>
  <form method="post" class="dojo-checkin">
    <?php wp_nonce_field('dojo_checkin','dojo_checkin_nonce'); ?>
    <p><label>Student</label>
    <select name="student_id" required>
      <option value="">Select</option>
      <?php foreach($students as $s) echo '<option value="'.esc_attr($s->ID).'">'.esc_html($s->post_title).'</option>'; ?>
    </select></p>

    <p><label>Class</label>
    <select name="class_id" required>
      <option value="">Select</option>
      <?php foreach($classes as $c) echo '<option value="'.esc_attr($c->ID).'">'.esc_html($c->post_title).'</option>'; ?>
    </select></p>

    <p><button type="submit" class="button button-primary">Check In</button></p>
  </form>
  <?php
  return ob_get_clean();
});
