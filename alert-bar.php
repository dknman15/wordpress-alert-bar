<?php
function custom_alert_bar_menu() {
	
	global $wp_roles; 
	$wp_roles->add_cap( 'administrator', 'view_alert_bar_menu' ); 
	$wp_roles->add_cap( 'contributor', 'view_alert_bar_menu' );
	
	add_menu_page(
		'Alert Bar Settings', // Page title
		'Alert Bar',      // Menu title
		'view_alert_bar_menu',      // Capability required to access the menu
		'custom-alert-bar', // Menu slug (unique identifier)
		'custom_alert_bar_content', // Callback function to display page content
		'dashicons-warning', // Icon URL or Dashicon class
		20                     // Position in the menu (optional)
	);
}
add_action( 'admin_menu', 'custom_alert_bar_menu' );

function custom_alert_bar_content() {

	// Check user capabilities
    if (!current_user_can('view_alert_bar_menu')) {
        return;
    }

    // Handle form submission and save settings
    if (isset($_POST['custom_alert_bar_submit'])) {
        update_option('custom_alert_bar_message', sanitize_text_field($_POST['alert_message']));
        update_option('custom_alert_bar_enabled', isset($_POST['alert_enabled']) ? '1' : '0');
        // Add other settings as needed (e.g., background color, text color)
        echo '<div class="notice notice-success"><p>Settings saved.</p></div>';
    }

    // Retrieve current settings
    $alert_message = get_option('custom_alert_bar_message', '');
    $alert_enabled = get_option('custom_alert_bar_enabled', '0');
    ?>
    <div class="wrap">
        <h1>Alert Bar Settings</h1>
        <form method="post">
            <table class="form-table">
                <tr>
                    <th scope="row"><label for="alert_message">Alert Message</label></th>
                    <td><textarea name="alert_message" id="alert_message" rows="5" cols="50"><?php echo esc_textarea($alert_message); ?></textarea></td>
                </tr>
                <tr>
                    <th scope="row"><label for="alert_enabled">Enable Alert Bar</label></th>
                    <td><input type="checkbox" name="alert_enabled" id="alert_enabled" <?php checked($alert_enabled, '1'); ?>></td>
                </tr>
                <!-- Add more fields for styling or other options -->
            </table>
            <?php submit_button('Save Settings', 'primary', 'custom_alert_bar_submit'); ?>
        </form>
    </div>
<?php
}



?>