<?php
/**
 * Settings → Share on Disbigle.
 *
 * @package ShareOnDisbigle
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The settings page: Disbigle server, where the button goes, how it looks.
 */
class Share_On_Disbigle_Settings {

	/**
	 * Hooks up the page and the settings.
	 */
	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'add_page' ) );
		add_action( 'admin_init', array( __CLASS__, 'register_settings' ) );
		add_filter( 'plugin_action_links_' . plugin_basename( SHARE_ON_DISBIGLE_FILE ), array( __CLASS__, 'action_links' ) );
	}

	/**
	 * Adds the page under Settings.
	 */
	public static function add_page() {
		add_options_page(
			__( 'Share on Disbigle', 'share-on-disbigle' ),
			__( 'Share on Disbigle', 'share-on-disbigle' ),
			'manage_options',
			'share-on-disbigle',
			array( __CLASS__, 'render_page' )
		);
	}

	/**
	 * A "Settings" link next to the plugin in the plugin list.
	 *
	 * @param string[] $links Existing links.
	 * @return string[]
	 */
	public static function action_links( $links ) {
		array_unshift(
			$links,
			sprintf(
				'<a href="%s">%s</a>',
				esc_url( admin_url( 'options-general.php?page=share-on-disbigle' ) ),
				esc_html__( 'Settings', 'share-on-disbigle' )
			)
		);
		return $links;
	}

	/**
	 * The option and its fields.
	 */
	public static function register_settings() {
		register_setting(
			'share_on_disbigle',
			Share_On_Disbigle::OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( __CLASS__, 'sanitize' ),
				'default'           => array(),
			)
		);

		add_settings_section( 'share_on_disbigle_main', '', '__return_false', 'share-on-disbigle' );

		add_settings_field(
			'server',
			__( 'Disbigle server', 'share-on-disbigle' ),
			array( __CLASS__, 'field_server' ),
			'share-on-disbigle',
			'share_on_disbigle_main',
			array( 'label_for' => 'share-on-disbigle-server' )
		);
		add_settings_field(
			'post_types',
			__( 'Show the button after', 'share-on-disbigle' ),
			array( __CLASS__, 'field_post_types' ),
			'share-on-disbigle',
			'share_on_disbigle_main'
		);
		add_settings_field(
			'position',
			__( 'Position', 'share-on-disbigle' ),
			array( __CLASS__, 'field_position' ),
			'share-on-disbigle',
			'share_on_disbigle_main'
		);
		add_settings_field(
			'style',
			__( 'Button', 'share-on-disbigle' ),
			array( __CLASS__, 'field_style' ),
			'share-on-disbigle',
			'share_on_disbigle_main'
		);
	}

	/**
	 * Keeps only valid values: an https address, existing public post types, a known style.
	 *
	 * @param mixed $input Submitted values.
	 * @return array
	 */
	public static function sanitize( $input ) {
		$input  = is_array( $input ) ? $input : array();
		$output = array();

		$server = isset( $input['server'] ) ? trim( (string) $input['server'] ) : '';
		$server = untrailingslashit( esc_url_raw( $server, array( 'https' ) ) );
		if ( '' === $server && ! empty( $input['server'] ) ) {
			add_settings_error(
				Share_On_Disbigle::OPTION,
				'server',
				__( 'The Disbigle server must be an https address, like https://app.disbigle.com.', 'share-on-disbigle' )
			);
			$server = untrailingslashit( Share_On_Disbigle::options()['server'] );
		}
		$output['server'] = '' !== $server ? $server : SHARE_ON_DISBIGLE_DEFAULT_SERVER;

		$public               = array_diff( get_post_types( array( 'public' => true ) ), array( 'attachment' ) );
		$chosen               = isset( $input['post_types'] ) && is_array( $input['post_types'] ) ? $input['post_types'] : array();
		$output['post_types'] = array_values( array_intersect( array_map( 'sanitize_key', $chosen ), $public ) );

		$output['position'] = isset( $input['position'] ) && in_array( $input['position'], array( 'before', 'both' ), true ) ? $input['position'] : 'after';

		$output['style'] = isset( $input['style'] ) && 'icon' === $input['style'] ? 'icon' : 'full';

		return $output;
	}

	/**
	 * Server address field.
	 */
	public static function field_server() {
		printf(
			'<input type="url" class="regular-text code" id="share-on-disbigle-server" name="%s[server]" value="%s" placeholder="%s" />',
			esc_attr( Share_On_Disbigle::OPTION ),
			esc_attr( Share_On_Disbigle::options()['server'] ),
			esc_attr( SHARE_ON_DISBIGLE_DEFAULT_SERVER )
		);
		printf(
			'<p class="description">%s</p>',
			esc_html__( 'Where readers post what they share. Leave it as it is unless you run your own Disbigle server.', 'share-on-disbigle' )
		);
	}

	/**
	 * Post type checkboxes.
	 */
	public static function field_post_types() {
		$chosen = Share_On_Disbigle::options()['post_types'];
		echo '<fieldset>';
		foreach ( get_post_types( array( 'public' => true ), 'objects' ) as $type ) {
			if ( 'attachment' === $type->name ) {
				continue;
			}
			printf(
				'<label><input type="checkbox" name="%s[post_types][]" value="%s"%s /> %s</label><br />',
				esc_attr( Share_On_Disbigle::OPTION ),
				esc_attr( $type->name ),
				checked( in_array( $type->name, $chosen, true ), true, false ),
				esc_html( $type->labels->name )
			);
		}
		printf(
			'<p class="description">%s</p>',
			wp_kses(
				__( 'You can also place the button yourself with the <strong>Share on Disbigle</strong> block or the <code>[disbigle_share]</code> shortcode.', 'share-on-disbigle' ),
				array(
					'strong' => array(),
					'code'   => array(),
				)
			)
		);
		echo '</fieldset>';
	}

	/**
	 * Position radios: before the content, after it, or both.
	 */
	public static function field_position() {
		self::radios(
			'position',
			Share_On_Disbigle::options()['position'],
			array(
				'after'  => __( 'After the content', 'share-on-disbigle' ),
				'before' => __( 'Before the content', 'share-on-disbigle' ),
				'both'   => __( 'Before and after the content', 'share-on-disbigle' ),
			)
		);
	}

	/**
	 * A group of radio buttons for one setting.
	 *
	 * @param string   $name    Setting key.
	 * @param string   $current Current value.
	 * @param string[] $choices Value => label.
	 */
	private static function radios( $name, $current, $choices ) {
		echo '<fieldset>';
		foreach ( $choices as $value => $label ) {
			printf(
				'<label><input type="radio" name="%s[%s]" value="%s"%s /> %s</label><br />',
				esc_attr( Share_On_Disbigle::OPTION ),
				esc_attr( $name ),
				esc_attr( $value ),
				checked( $current, $value, false ),
				esc_html( $label )
			);
		}
		echo '</fieldset>';
	}

	/**
	 * Button style radios.
	 */
	public static function field_style() {
		self::radios(
			'style',
			Share_On_Disbigle::options()['style'],
			array(
				'full' => __( 'Logo and "Share on Disbigle"', 'share-on-disbigle' ),
				'icon' => __( 'Logo only', 'share-on-disbigle' ),
			)
		);
	}

	/**
	 * The page.
	 */
	public static function render_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		echo '<div class="wrap">';
		printf( '<h1>%s</h1>', esc_html__( 'Share on Disbigle', 'share-on-disbigle' ) );
		printf(
			'<p>%s</p>',
			esc_html__( 'Readers who click the button land on Disbigle with your title and link ready to post. If they are not signed in, Disbigle asks them to sign in or join first.', 'share-on-disbigle' )
		);
		echo '<form action="options.php" method="post">';
		settings_fields( 'share_on_disbigle' );
		do_settings_sections( 'share-on-disbigle' );
		submit_button();
		echo '</form></div>';
	}
}
