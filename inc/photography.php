<?php
/**
 * Photography switch.
 *
 * The site launches without photography. Every block keeps its photo
 * version and also has a type-and-colour version; this switch decides
 * which one renders. After the photoshoot, add the images in the CMS and
 * turn "Show photography" on under Site Information. No code changes needed.
 *
 * @package Canyon
 */

/**
 * Whether photos and video should render.
 *
 * Defaults to false until the option is saved as on.
 *
 * @return bool
 */
function canyon_has_photography() {
	static $enabled = null;

	if ( null === $enabled ) {
		$enabled = function_exists( 'get_field' ) && (bool) get_field( 'show_photography', 'options' );
	}

	return $enabled;
}

/**
 * Register the switch on the Site Information options page.
 */
function canyon_register_photography_field() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group( array(
		'key'      => 'group_canyon_photography',
		'title'    => 'Photography',
		'fields'   => array(
			array(
				'key'           => 'field_canyon_show_photography',
				'label'         => 'Show photography',
				'name'          => 'show_photography',
				'type'          => 'true_false',
				'instructions'  => 'Off: the site uses its image-free design (type, colour and brand graphics), and the video mask and image tab blocks are hidden. On: photos and video chosen in each block are shown.',
				'ui'            => 1,
				'default_value' => 0,
			),
		),
		'location' => array(
			array(
				array(
					'param'    => 'options_page',
					'operator' => '==',
					'value'    => 'site-info',
				),
			),
		),
		'menu_order' => 0,
		'position'   => 'side',
	) );
}
add_action( 'acf/init', 'canyon_register_photography_field' );

/**
 * Add a body class so the stylesheet can switch layouts.
 *
 * @param array $classes Body classes.
 * @return array
 */
function canyon_photography_body_class( $classes ) {
	$classes[] = canyon_has_photography() ? 'has-photography' : 'no-photography';
	return $classes;
}
add_filter( 'body_class', 'canyon_photography_body_class' );

/**
 * Two-digit index for the typographic design ("01", "02" ...).
 *
 * @param int $n Position, starting at 1.
 * @return string
 */
function canyon_index( $n ) {
	return str_pad( (string) (int) $n, 2, '0', STR_PAD_LEFT );
}

/**
 * Next number in a named sequence for this page view, so repeated blocks
 * of one type are numbered 01, 02, 03 down the page.
 *
 * @param string $sequence Sequence name.
 * @return int
 */
function canyon_next_index( $sequence ) {
	static $counters = array();
	$counters[ $sequence ] = isset( $counters[ $sequence ] ) ? $counters[ $sequence ] + 1 : 1;
	return $counters[ $sequence ];
}
