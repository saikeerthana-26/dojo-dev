<?php
// inc/admin.php
if (!defined('ABSPATH')) exit;

add_action('admin_menu', function(){
  add_options_page('Dojo Lite', 'Dojo Lite', 'manage_options', 'dojo-lite', 'dojo_admin_page');
});

function dojo_admin_page(){
  if (!current_user_can('manage_options')) return;
  if ($_POST && check_admin_referer('dojo_admin_save')) {
    update_option('dojo_webhook_url', esc_url_raw($_POST['dojo_webhook_url'] ?? ''));
    update_option('dojo_rest_token', sanitize_text_field($_POST['dojo_rest_token'] ?? ''));
    echo '<div class="updated"><p>Saved.</p></div>';
  } ?>
  <div class="wrap"><h1>Dojo Lite</h1>
    <form method="post">
      <?php wp_nonce_field('dojo_admin_save'); ?>
      <table class="form-table" role="presentation">
        <tr>
          <th scope="row"><label for="dojo_webhook_url">Webhook URL</label></th>
          <td><input id="dojo_webhook_url" name="dojo_webhook_url" type="url" value="<?php echo esc_attr(get_option('dojo_webhook_url','')); ?>" class="regular-text"></td>
        </tr>
        <tr>
          <th scope="row"><label for="dojo_rest_token">REST Bearer Token</label></th>
          <td><input id="dojo_rest_token" name="dojo_rest_token" type="text" value="<?php echo esc_attr(get_option('dojo_rest_token','')); ?>" class="regular-text"></td>
        </tr>
      </table>
      <?php submit_button('Save'); ?>
    </form>
  </div>
<?php }
