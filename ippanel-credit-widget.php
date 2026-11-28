<?php
/**
 * Plugin Name: IPPanel Credit Widget
 * Plugin URI: https://moeinmollaee.com
 * Description: Display IPPanel SMS panel credit in the WordPress dashboard.
 * Version: 1.0.0
 * Author: Moein Mollaee
 * Author URI: https://moeinmollaee.com
 * Text Domain: ippanel-credit-widget
 * Domain Path: /languages
 * Requires at least: 5.0
 * Requires PHP: 7.2
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'IPPANEL_CW_VERSION', '1.0.0' );
define( 'IPPANEL_CW_PLUGIN_FILE', __FILE__ );
define( 'IPPANEL_CW_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'IPPANEL_CW_OPTION_KEY', 'ippanel_cw_settings' );
define( 'IPPANEL_CW_LOW_CREDIT_THRESHOLD', 500000 );

/**
 * Main plugin class for the IPPanel credit dashboard widget.
 */
class Ippanel_Credit_Widget {

	private static $instance = null;
	private $domain = 'https://ippanel.com';

	public static function get_instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		add_action( 'init', array( $this, 'load_textdomain' ) );
		add_filter( 'all_plugins', array( $this, 'localize_plugin_headers' ) );
		add_action( 'admin_menu', array( $this, 'add_settings_page' ) );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
		add_action( 'wp_dashboard_setup', array( $this, 'add_dashboard_widget' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_scripts' ) );
		add_action( 'wp_ajax_ippanel_cw_refresh_credit', array( $this, 'ajax_refresh_credit' ) );
	}

	/**
	 * Load plugin translations.
	 */
	public function load_textdomain() {
		load_plugin_textdomain(
			'ippanel-credit-widget',
			false,
			dirname( plugin_basename( IPPANEL_CW_PLUGIN_FILE ) ) . '/languages'
		);
	}

	/**
	 * Show Persian plugin name/description when the site locale is Persian.
	 *
	 * @param array $plugins Installed plugins list.
	 * @return array
	 */
	public function localize_plugin_headers( $plugins ) {
		$basename = plugin_basename( IPPANEL_CW_PLUGIN_FILE );
		if ( ! isset( $plugins[ $basename ] ) ) {
			return $plugins;
		}

		$locale = function_exists( 'determine_locale' ) ? determine_locale() : get_locale();
		if ( 0 === strpos( $locale, 'fa' ) ) {
			$plugins[ $basename ]['Name']        = 'ویجت اعتبار ippanel';
			$plugins[ $basename ]['Description'] = 'نمایش اعتبار پنل پیامکی ippanel در داشبورد وردپرس';
		}

		return $plugins;
	}

	/**
	 * Add settings page under Settings.
	 */
	public function add_settings_page() {
		add_options_page(
			__( 'IPPanel Credit Settings', 'ippanel-credit-widget' ),
			__( 'IPPanel Credit', 'ippanel-credit-widget' ),
			'manage_options',
			'ippanel-credit-widget',
			array( $this, 'render_settings_page' )
		);
	}

	/**
	 * Register plugin settings.
	 */
	public function register_settings() {
		register_setting(
			'ippanel_cw_settings_group',
			IPPANEL_CW_OPTION_KEY,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( $this, 'sanitize_settings' ),
			)
		);
	}

	/**
	 * Sanitize and store settings.
	 *
	 * @param array $input Raw settings input.
	 * @return array
	 */
	public function sanitize_settings( $input ) {
		$sanitized = array();
		if ( ! empty( $input['username'] ) ) {
			$sanitized['username'] = sanitize_text_field( $input['username'] );
		}
		if ( ! empty( $input['password'] ) ) {
			$sanitized['password'] = sanitize_text_field( $input['password'] );
		}
		return $sanitized;
	}

	/**
	 * Render settings page.
	 */
	public function render_settings_page() {
		$settings = get_option( IPPANEL_CW_OPTION_KEY, array() );
		$username = isset( $settings['username'] ) ? $settings['username'] : '';
		$password = isset( $settings['password'] ) ? $settings['password'] : '';
		$dir_style = is_rtl() ? 'direction: rtl; text-align: right;' : 'direction: ltr; text-align: left;';
		?>
		<div class="wrap" style="<?php echo esc_attr( $dir_style ); ?>">
			<h1><?php echo esc_html__( 'IPPanel Credit Widget Settings', 'ippanel-credit-widget' ); ?></h1>
			<form method="post" action="options.php">
				<?php settings_fields( 'ippanel_cw_settings_group' ); ?>
				<table class="form-table">
					<tr>
						<th scope="row"><label for="ippanel_username"><?php echo esc_html__( 'Username', 'ippanel-credit-widget' ); ?></label></th>
						<td>
							<input type="text" id="ippanel_username" name="<?php echo esc_attr( IPPANEL_CW_OPTION_KEY ); ?>[username]" value="<?php echo esc_attr( $username ); ?>" class="regular-text" dir="ltr" autocomplete="username" />
							<p class="description"><?php echo esc_html__( 'Your IPPanel.com SMS panel username.', 'ippanel-credit-widget' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="ippanel_password"><?php echo esc_html__( 'Password', 'ippanel-credit-widget' ); ?></label></th>
						<td>
							<input type="password" id="ippanel_password" name="<?php echo esc_attr( IPPANEL_CW_OPTION_KEY ); ?>[password]" value="<?php echo esc_attr( $password ); ?>" class="regular-text" dir="ltr" autocomplete="current-password" />
							<p class="description"><?php echo esc_html__( 'Your SMS panel password.', 'ippanel-credit-widget' ); ?></p>
						</td>
					</tr>
				</table>
				<?php submit_button( __( 'Save Settings', 'ippanel-credit-widget' ) ); ?>
			</form>
			<hr />
			<p><a href="https://ippanel.com" target="_blank" rel="noopener noreferrer"><?php echo esc_html__( 'IPPanel SMS panel', 'ippanel-credit-widget' ); ?></a></p>
		</div>
		<?php
	}

	/**
	 * Register the dashboard widget.
	 */
	public function add_dashboard_widget() {
		wp_add_dashboard_widget(
			'ippanel_credit_widget',
			__( 'SMS Panel Credit', 'ippanel-credit-widget' ),
			array( $this, 'render_dashboard_widget' ),
			null,
			null,
			'side',
			'high'
		);
	}

	/**
	 * Render dashboard widget content.
	 */
	public function render_dashboard_widget() {
		$settings = get_option( IPPANEL_CW_OPTION_KEY, array() );
		$username = isset( $settings['username'] ) ? $settings['username'] : '';
		$password = isset( $settings['password'] ) ? $settings['password'] : '';
		$dir_style = is_rtl() ? 'direction: rtl; text-align: right;' : 'direction: ltr; text-align: left;';

		if ( empty( $username ) || empty( $password ) ) {
			printf(
				'<p style="color:#d63638;">%s</p>',
				wp_kses(
					sprintf(
						/* translators: %s: settings page URL */
						__( 'Please enter your SMS panel username and password on the <a href="%s">settings page</a>.', 'ippanel-credit-widget' ),
						esc_url( admin_url( 'options-general.php?page=ippanel-credit-widget' ) )
					),
					array( 'a' => array( 'href' => array() ) )
				)
			);
			return;
		}

		$credit = $this->get_credit( $username, $password );
		$is_error = is_wp_error( $credit );
		if ( $is_error ) {
			$display = $credit->get_error_message();
			$credit_class = 'ippanel-error';
		} else {
			$formatted = $this->format_credit_display( $credit );
			$display = $formatted['display'];
			$credit_class = $formatted['is_low'] ? 'ippanel-low' : 'ippanel-success';
		}
		?>
		<div id="ippanel-credit-widget-content" style="<?php echo esc_attr( $dir_style ); ?>">
			<div class="ippanel-credit-display <?php echo esc_attr( $credit_class ); ?>">
				<span class="ippanel-credit-value"><?php echo esc_html( $display ); ?></span>
			</div>
			<p>
				<button type="button" class="button button-secondary" id="ippanel-refresh-credit">
					<span class="dashicons dashicons-update" style="vertical-align: middle;"></span>
					<?php echo esc_html__( 'Refresh', 'ippanel-credit-widget' ); ?>
				</button>
				<a href="https://smsync.ir" target="_blank" rel="noopener noreferrer" class="button button-secondary">
					<span class="dashicons dashicons-cart" style="vertical-align: middle;"></span>
					<?php echo esc_html__( 'Top up SMS panel', 'ippanel-credit-widget' ); ?>
				</a>
			</p>
		</div>
		<?php
	}

	/**
	 * Fetch credit from the IPPanel API.
	 *
	 * @param string|null $username Panel username.
	 * @param string|null $password Panel password.
	 * @return string|WP_Error
	 */
	public function get_credit( $username = null, $password = null ) {
		if ( null === $username || null === $password ) {
			$settings = get_option( IPPANEL_CW_OPTION_KEY, array() );
			$username = isset( $settings['username'] ) ? $settings['username'] : '';
			$password = isset( $settings['password'] ) ? $settings['password'] : '';
		}

		if ( empty( $username ) || empty( $password ) ) {
			return new WP_Error( 'no_credentials', __( 'Username or password is not configured.', 'ippanel-credit-widget' ) );
		}

		if ( ! function_exists( 'curl_init' ) ) {
			return new WP_Error( 'curl_missing', __( 'The cURL extension is not enabled on this server.', 'ippanel-credit-widget' ) );
		}

		$url = $this->domain . '/services.jspd';
		$params = array(
			'uname' => trim( $username ),
			'pass'  => trim( $password ),
			'op'    => 'credit',
		);

		$handler = curl_init( $url );
		curl_setopt( $handler, CURLOPT_CONNECTTIMEOUT, 5 );
		curl_setopt( $handler, CURLOPT_TIMEOUT, 20 );
		curl_setopt( $handler, CURLOPT_POST, true );
		curl_setopt( $handler, CURLOPT_POSTFIELDS, http_build_query( $params ) );
		curl_setopt( $handler, CURLOPT_RETURNTRANSFER, true );
		curl_setopt( $handler, CURLOPT_SSL_VERIFYPEER, true );

		$result = curl_exec( $handler );

		if ( curl_errno( $handler ) ) {
			$error = curl_error( $handler );
			curl_close( $handler );
			return new WP_Error(
				'connection_error',
				sprintf(
					/* translators: %s: cURL error message */
					__( 'Could not connect to the SMS service: %s', 'ippanel-credit-widget' ),
					$error
				)
			);
		}
		curl_close( $handler );

		$response = json_decode( $result );
		if ( json_last_error() !== JSON_ERROR_NONE || ! is_array( $response ) ) {
			return new WP_Error( 'invalid_response', __( 'Invalid response received from the server.', 'ippanel-credit-widget' ) );
		}

		$res_code = isset( $response[0] ) ? $response[0] : null;
		$res_data = isset( $response[1] ) ? $response[1] : null;

		if ( '0' === (string) $res_code ) {
			return sprintf(
				/* translators: %s: credit amount */
				__( '%s Rials', 'ippanel-credit-widget' ),
				(string) round( (float) $res_data )
			);
		}

		return new WP_Error( 'api_error', $this->get_error_message( $res_code ) );
	}

	/**
	 * Format credit display and flag low balance.
	 *
	 * @param string $credit_raw Formatted credit string.
	 * @return array{display:string,is_low:bool}
	 */
	private function format_credit_display( $credit_raw ) {
		$numeric = (int) preg_replace( '/[^0-9]/', '', $credit_raw );
		$is_low = $numeric < IPPANEL_CW_LOW_CREDIT_THRESHOLD;
		$display = $credit_raw;
		if ( $is_low ) {
			$display .= ' ' . __( '- Your credit is running low', 'ippanel-credit-widget' );
		}
		return array( 'display' => $display, 'is_low' => $is_low );
	}

	/**
	 * Map API error codes to translated messages.
	 *
	 * @param mixed $code API error code.
	 * @return string
	 */
	private function get_error_message( $code ) {
		$errors = array(
			'-10' => __( 'Could not connect to the SMS service.', 'ippanel-credit-widget' ),
			'962' => __( 'Incorrect username or password.', 'ippanel-credit-widget' ),
			'963' => __( 'Invalid access.', 'ippanel-credit-widget' ),
			'5'   => __( 'Insufficient credit.', 'ippanel-credit-widget' ),
			'2'   => __( 'The user account is restricted.', 'ippanel-credit-widget' ),
		);
		if ( isset( $errors[ (string) $code ] ) ) {
			return $errors[ (string) $code ];
		}
		return sprintf(
			/* translators: %s: error code */
			__( 'Error code: %s', 'ippanel-credit-widget' ),
			(string) $code
		);
	}

	/**
	 * AJAX handler to refresh credit.
	 */
	public function ajax_refresh_credit() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Unauthorized access.', 'ippanel-credit-widget' ) ) );
		}
		check_ajax_referer( 'ippanel_cw_refresh', 'nonce' );

		$credit = $this->get_credit();
		if ( is_wp_error( $credit ) ) {
			wp_send_json_error( array( 'message' => $credit->get_error_message() ) );
		}
		$formatted = $this->format_credit_display( $credit );
		wp_send_json_success( array(
			'credit' => $formatted['display'],
			'is_low' => $formatted['is_low'],
		) );
	}

	/**
	 * Enqueue admin scripts and styles on the dashboard.
	 *
	 * @param string $hook Current admin page hook.
	 */
	public function enqueue_scripts( $hook ) {
		if ( 'index.php' !== $hook ) {
			return;
		}
		wp_add_inline_script( 'jquery', $this->get_inline_script() );
		wp_add_inline_style( 'wp-admin', $this->get_inline_style() );
	}

	/**
	 * Build inline dashboard JavaScript.
	 *
	 * @return string
	 */
	private function get_inline_script() {
		$nonce = wp_create_nonce( 'ippanel_cw_refresh' );
		$update_error = __( 'Update failed', 'ippanel-credit-widget' );
		$script = <<<'JS'
		jQuery(function($){
			$('#ippanel-refresh-credit').on('click', function(){
				var btn = $(this);
				btn.prop('disabled', true).find('.dashicons').addClass('dashicons-update-spin');
				$.post(ajaxurl, {
					action: 'ippanel_cw_refresh_credit',
					nonce: '%NONCE%'
				}).done(function(r){
					if(r.success){
						var $el = $('.ippanel-credit-value').text(r.data.credit).parent();
						$el.removeClass('ippanel-error ippanel-success ippanel-low');
						$el.addClass(r.data.is_low ? 'ippanel-low' : 'ippanel-success');
					}else{
						$('.ippanel-credit-value').text(r.data.message).parent().removeClass('ippanel-success ippanel-low').addClass('ippanel-error');
					}
				}).fail(function(){
					$('.ippanel-credit-value').text('%UPDATE_ERROR%').parent().removeClass('ippanel-success').addClass('ippanel-error');
				}).always(function(){
					btn.prop('disabled', false).find('.dashicons').removeClass('dashicons-update-spin');
				});
			});
		});
JS;
		return str_replace(
			array( '%NONCE%', '%UPDATE_ERROR%' ),
			array( esc_js( $nonce ), esc_js( $update_error ) ),
			$script
		);
	}

	/**
	 * Build inline dashboard CSS.
	 *
	 * @return string
	 */
	private function get_inline_style() {
		$script = <<<'CSS'
		.ippanel-credit-display { padding: 12px; border-radius: 4px; font-size: 16px; font-weight: 600; }
		.ippanel-credit-display.ippanel-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
		.ippanel-credit-display.ippanel-low { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
		.ippanel-credit-display.ippanel-error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
		.dashicons-update-spin { animation: dashicons-spin 1s linear infinite; }
		@keyframes dashicons-spin { 100% { transform: rotate(360deg); } }
		#ippanel-credit-widget-content p .button:not(:last-child) { margin-inline-end: 8px; }
CSS;
		return $script;
	}
}

add_action( 'plugins_loaded', function() {
	Ippanel_Credit_Widget::get_instance();
} );
