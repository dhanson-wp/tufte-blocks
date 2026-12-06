<?php
/**
 * Light Dark Toggle support.
 *
 * The Light Dark Toggle block (wpcomsp/light-dark-toggle, from the Automattic
 * Special Projects blocks) stores a visitor's choice and adds
 * `wpcomsp-light-dark-active` to <html> while the page is in light mode. The
 * block leaves the colors to the theme, so this file maps that class to the
 * theme's two palettes: the default (dark) palette from theme.json and the
 * Light style variation from styles/light.json. Toggling switches between the
 * two variations.
 *
 * Nothing here runs unless the block renders on the page, so a site without
 * the plugin, or without the block in a template, is unchanged.
 *
 * @package Tufte_Blocks
 * @since 2.1.0
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The toggle's default mode on this page, or null when the block isn't on it.
 *
 * Block themes render the template before wp_head, so by the time the head
 * prints, every toggle on the page has passed through the render filter below.
 *
 * @since 2.1.0
 * @param string|null $mode Mode to record. Omit to read.
 * @return string|null 'light', 'dark', or null.
 */
function tufte_blocks_light_dark_mode( ?string $mode = null ): ?string {
	static $default_mode = null;

	if ( null !== $mode && null === $default_mode ) {
		$default_mode = 'light' === $mode ? 'light' : 'dark';
	}

	return $default_mode;
}

/**
 * The sun/moon icon drawn inside the toggle.
 *
 * One shape morphs between the two: in dark mode the disc grows and a masked
 * circle slides in to bite a crescent out of it while the rays fold away; in
 * light mode the bite slides off and the rays return. CSS keyed to the class
 * on <html> drives it, so it's right from the first paint.
 *
 * @since 2.1.0
 * @return string SVG markup.
 */
function tufte_blocks_light_dark_icon(): string {
	$mask = wp_unique_id( 'tufte-scheme-mask-' );
	$rays = '';

	for ( $i = 0; $i < 8; $i++ ) {
		$rays .= sprintf( '<line x1="12" y1="1.75" x2="12" y2="3.75" transform="rotate(%d 12 12)"/>', $i * 45 );
	}

	return '<svg class="tufte-scheme-icon" viewBox="0 0 24 24" width="22" height="22" aria-hidden="true" focusable="false">'
		. '<mask id="' . esc_attr( $mask ) . '" maskUnits="userSpaceOnUse" x="0" y="0" width="24" height="24"><rect width="24" height="24" fill="#fff"/>'
		. '<circle class="tufte-scheme-icon__bite" cx="26" cy="6" r="6" fill="#000"/></mask>'
		. '<g mask="url(#' . esc_attr( $mask ) . ')"><circle class="tufte-scheme-icon__core" cx="12" cy="12" r="5" fill="currentColor"/></g>'
		. '<g class="tufte-scheme-icon__rays" stroke="currentColor" stroke-width="1.5" stroke-linecap="round">' . $rays . '</g>'
		. '</svg>';
}

/**
 * Record the toggle's default mode when it renders, and draw its icon.
 *
 * @since 2.1.0
 * @param string $block_content Rendered block.
 * @param array  $block         Parsed block.
 * @return string Block content with the icon inside the button.
 */
function tufte_blocks_light_dark_record( string $block_content, array $block ): string {
	$mode = $block['attrs']['defaultMode'] ?? 'light'; // The block's own default.
	tufte_blocks_light_dark_mode( (string) $mode );

	// The block labels the button with its default mode; name the mode it switches to.
	$tags = new WP_HTML_Tag_Processor( $block_content );
	if ( $tags->next_tag( 'button' ) ) {
		/* translators: %s: color mode, "light" or "dark". */
		$tags->set_attribute( 'aria-label', sprintf( __( 'Switch to %s mode', 'tufte-blocks' ), 'dark' === tufte_blocks_light_dark_mode() ? 'light' : 'dark' ) );
		$block_content = $tags->get_updated_html();
	}

	$position = strrpos( $block_content, '</button>' );
	if ( false === $position ) {
		return $block_content;
	}

	return substr_replace( $block_content, tufte_blocks_light_dark_icon(), $position, 0 );
}
add_filter( 'render_block_wpcomsp/light-dark-toggle', 'tufte_blocks_light_dark_record', 10, 2 );

/**
 * CSS custom properties for a palette, as declarations.
 *
 * @since 2.1.0
 * @param array $palette Palette entries with slug and color.
 * @return string Declarations like `--wp--preset--color--background:#151515;`.
 */
function tufte_blocks_light_dark_declarations( array $palette ): string {
	$css = '';

	foreach ( $palette as $entry ) {
		$slug  = (string) ( $entry['slug'] ?? '' );
		$color = (string) ( $entry['color'] ?? '' );

		// Slugs are preset names; colors must not be able to close the rule.
		if ( ! preg_match( '/^[a-z0-9-]+$/', $slug ) || '' === $color || preg_match( '/[;{}<>]/', $color ) ) {
			continue;
		}

		$css .= '--wp--preset--color--' . $slug . ':' . $color . ';';
	}

	return $css;
}

/**
 * The two palettes the toggle switches between.
 *
 * Dark is the theme's own palette (a child theme's theme.json included); light
 * is the Light style variation, which a child theme may override with its own
 * styles/light.json.
 *
 * @since 2.1.0
 * @return array{dark: array, light: array}
 */
function tufte_blocks_light_dark_palettes(): array {
	$settings = WP_Theme_JSON_Resolver::get_theme_data()->get_settings();
	$dark     = $settings['color']['palette']['theme'] ?? array();

	$light      = array();
	$light_file = get_theme_file_path( 'styles/light.json' );
	if ( is_readable( $light_file ) ) {
		$variation = wp_json_file_decode( $light_file, array( 'associative' => true ) );
		$light     = $variation['settings']['color']['palette'] ?? array();
	}

	return array(
		'dark'  => is_array( $dark ) ? $dark : array(),
		'light' => is_array( $light ) ? $light : array(),
	);
}

/**
 * Set the mode on <html> before the page paints.
 *
 * The block's own script waits for domReady, so a visitor who chose the other
 * mode would see a flash of the default on every page. This reads the same
 * localStorage key the block writes and applies the class first.
 *
 * @since 2.1.0
 * @return void
 */
function tufte_blocks_light_dark_head_script(): void {
	$mode = tufte_blocks_light_dark_mode();
	if ( null === $mode ) {
		return;
	}

	$script = sprintf(
		'(function(){var m=%s;try{var s=window.localStorage.wpcomsp_light_dark_mode;if(s==="light"||s==="dark"){m=s;}}catch(e){}document.documentElement.classList.toggle("wpcomsp-light-dark-active",m==="light");})();',
		wp_json_encode( $mode )
	);

	wp_print_inline_script_tag( $script, array( 'id' => 'tufte-blocks-light-dark' ) );
}
add_action( 'wp_head', 'tufte_blocks_light_dark_head_script', 0 );

/**
 * Enqueue the palettes and the toggle's styles when the toggle is on the page.
 *
 * `html.wpcomsp-light-dark-active` outranks the `:root` presets from global
 * styles, and both palettes are written out so the toggle works whichever
 * variation the site starts in.
 *
 * @since 2.1.0
 * @return void
 */
function tufte_blocks_light_dark_enqueue(): void {
	if ( null === tufte_blocks_light_dark_mode() ) {
		return;
	}

	$palettes = tufte_blocks_light_dark_palettes();
	$css      = sprintf(
		'html:not(.wpcomsp-light-dark-active){%1$scolor-scheme:dark;}html.wpcomsp-light-dark-active{%2$scolor-scheme:light;}',
		tufte_blocks_light_dark_declarations( $palettes['dark'] ),
		tufte_blocks_light_dark_declarations( $palettes['light'] )
	);

	wp_enqueue_style(
		'tufte-blocks-light-dark-toggle',
		get_template_directory_uri() . '/assets/css/light-dark-toggle.css',
		array(),
		TUFTE_BLOCKS_VERSION
	);
	wp_add_inline_style( 'tufte-blocks-light-dark-toggle', $css );

	wp_enqueue_script(
		'tufte-blocks-light-dark-toggle',
		get_template_directory_uri() . '/assets/js/light-dark-toggle.js',
		array(),
		TUFTE_BLOCKS_VERSION,
		array( 'strategy' => 'defer' )
	);
}
add_action( 'wp_enqueue_scripts', 'tufte_blocks_light_dark_enqueue' );
