<?php
/**
 * The button: where it shows up and what it links to.
 *
 * @package ShareOnDisbigle
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Renders the "Share on Disbigle" button after content, in the shortcode and in the block.
 */
class Share_On_Disbigle {

	const OPTION = 'share_on_disbigle';

	/**
	 * Hooks everything up.
	 */
	public static function init() {
		add_action( 'init', array( __CLASS__, 'register' ) );
		add_filter( 'the_content', array( __CLASS__, 'append_to_content' ), 20 );
	}

	/**
	 * Translations, stylesheet, shortcode and block.
	 */
	public static function register() {
		load_plugin_textdomain( 'share-on-disbigle', false, dirname( plugin_basename( SHARE_ON_DISBIGLE_FILE ) ) . '/languages' );

		wp_register_style(
			'share-on-disbigle',
			plugins_url( 'assets/share-on-disbigle.css', SHARE_ON_DISBIGLE_FILE ),
			array(),
			SHARE_ON_DISBIGLE_VERSION
		);

		add_shortcode( 'disbigle_share', array( __CLASS__, 'shortcode' ) );

		register_block_type(
			dirname( SHARE_ON_DISBIGLE_FILE ) . '/block',
			array( 'render_callback' => array( __CLASS__, 'render_block' ) )
		);
		wp_set_script_translations(
			generate_block_asset_handle( 'share-on-disbigle/button', 'editorScript' ),
			'share-on-disbigle',
			dirname( SHARE_ON_DISBIGLE_FILE ) . '/languages'
		);
	}

	/**
	 * The saved settings, with defaults for anything missing.
	 *
	 * @return array{server: string, post_types: string[], position: string, style: string}
	 */
	public static function options() {
		$saved = get_option( self::OPTION, array() );
		$saved = is_array( $saved ) ? $saved : array();
		return array(
			'server'     => isset( $saved['server'] ) && '' !== $saved['server'] ? $saved['server'] : SHARE_ON_DISBIGLE_DEFAULT_SERVER,
			'post_types' => isset( $saved['post_types'] ) && is_array( $saved['post_types'] ) ? $saved['post_types'] : array( 'post' ),
			'position'   => isset( $saved['position'] ) && in_array( $saved['position'], array( 'before', 'both' ), true ) ? $saved['position'] : 'after',
			'style'      => isset( $saved['style'] ) && 'icon' === $saved['style'] ? 'icon' : 'full',
		);
	}

	/**
	 * The Disbigle address that opens the composer with the post's title and link.
	 *
	 * @param WP_Post|int|null $post The post to share; the current one by default.
	 * @return string
	 */
	public static function share_url( $post = null ) {
		$post = get_post( $post );
		if ( ! $post ) {
			return '';
		}
		$title = html_entity_decode( wp_strip_all_tags( get_the_title( $post ) ), ENT_QUOTES, 'UTF-8' );
		$link  = get_permalink( $post );
		$text  = '' !== trim( $title ) ? $title . ' ' . $link : $link;

		/**
		 * Filters the text put in the Disbigle composer (title, a space and the link by default).
		 *
		 * @param string  $text The text.
		 * @param WP_Post $post The post being shared.
		 */
		$text = apply_filters( 'share_on_disbigle_text', $text, $post );

		$server = untrailingslashit( self::options()['server'] );
		return $server . '/share?text=' . rawurlencode( $text );
	}

	/**
	 * The button's HTML.
	 *
	 * @param WP_Post|int|null $post  The post to share; the current one by default.
	 * @param string|null      $style "full" (icon and text) or "icon"; the setting by default.
	 * @return string
	 */
	public static function button( $post = null, $style = null ) {
		$url = self::share_url( $post );
		if ( '' === $url ) {
			return '';
		}
		$style = in_array( $style, array( 'full', 'icon' ), true ) ? $style : self::options()['style'];
		$label = __( 'Share on Disbigle', 'share-on-disbigle' );
		wp_enqueue_style( 'share-on-disbigle' );

		$icon = sprintf(
			'<img class="share-on-disbigle__icon" src="%s" alt="" width="20" height="20" />',
			esc_url( plugins_url( 'assets/disbigle.svg', SHARE_ON_DISBIGLE_FILE ) )
		);
		$text = 'icon' === $style
			? sprintf( '<span class="screen-reader-text">%s</span>', esc_html( $label ) )
			: sprintf( '<span class="share-on-disbigle__label">%s</span>', esc_html( $label ) );

		return sprintf(
			'<div class="share-on-disbigle"><a class="share-on-disbigle__button share-on-disbigle__button--%1$s" href="%2$s" target="_blank" rel="noopener noreferrer nofollow"%3$s>%4$s%5$s</a></div>',
			esc_attr( $style ),
			esc_url( $url ),
			'icon' === $style ? sprintf( ' title="%s"', esc_attr( $label ) ) : '',
			$icon,
			$text
		);
	}

	/**
	 * Adds the button before and/or after the content of the chosen post types, on their own page.
	 *
	 * @param string $content The post content.
	 * @return string
	 */
	public static function append_to_content( $content ) {
		if ( ! is_singular() || ! in_the_loop() || ! is_main_query() ) {
			return $content;
		}
		$post = get_post();
		if ( ! $post || ! in_array( $post->post_type, self::options()['post_types'], true ) ) {
			return $content;
		}
		if ( has_shortcode( $content, 'disbigle_share' ) || has_block( 'share-on-disbigle/button', $post ) ) {
			return $content;
		}
		$button   = self::button( $post );
		$position = self::options()['position'];
		$before   = 'after' !== $position ? $button : '';
		$after    = 'before' !== $position ? $button : '';
		return $before . $content . $after;
	}

	/**
	 * `[disbigle_share]` or `[disbigle_share style="icon"]`.
	 *
	 * @param array|string $atts Shortcode attributes.
	 * @return string
	 */
	public static function shortcode( $atts ) {
		$atts = shortcode_atts( array( 'style' => '' ), $atts, 'disbigle_share' );
		return self::button( null, '' !== $atts['style'] ? $atts['style'] : null );
	}

	/**
	 * The block, rendered on the server.
	 *
	 * @param array         $attributes Block attributes.
	 * @param string        $content    Inner content (none).
	 * @param WP_Block|null $block      The block, whose context names the post in query loops.
	 * @return string
	 */
	public static function render_block( $attributes, $content = '', $block = null ) {
		$display = isset( $attributes['display'] ) && '' !== $attributes['display'] ? $attributes['display'] : null;
		$post_id = $block instanceof WP_Block && ! empty( $block->context['postId'] ) ? (int) $block->context['postId'] : null;
		return self::button( $post_id, $display );
	}
}
