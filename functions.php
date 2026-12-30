<?php
/**
 * Canyon functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Canyon
 */

/**
 * Custom template tags for _s theme.
 */
require get_template_directory() . '/inc/theme-setup.php';

/**
 * Enqueue scripts and styles.
 */
function canyon_scripts() {

	$themecsspath = get_template_directory() . '/style.css';
	$style_ver = filemtime( $themecsspath );
	$themejspath = get_template_directory() . '/app.js';
	$js_ver = filemtime( $themejspath );

	wp_enqueue_style( 'theme-style', get_stylesheet_uri(), array(), $style_ver );

	wp_enqueue_script( 'theme-js', get_template_directory_uri() . '/app.js', false, $js_ver, true );

	wp_enqueue_style( 'gfont', 'https://fonts.googleapis.com/css2?family=Trispace:wdth,wght@75..125,100..800&display=swap');

	// Climbing gym portal embed, which powers the waiver lightbox. Deferred:
	// it only registers delegated listeners on window and reads data-redpoint
	// at click time, so it never needs to run while the page is parsing.
	// null version so no ?ver= is appended to a third party URL.
	wp_enqueue_script(
		'redpoint-embed',
		'https://portal.canyonclimbing.com.au/js/embed.js',
		array(),
		null,
		array( 'strategy' => 'defer', 'in_footer' => false )
	);

}
add_action( 'wp_enqueue_scripts', 'canyon_scripts' );


/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Custom Shortcodes
 */
// require get_template_directory() . '/inc/shortcodes.php';


/**
 * Custom Post Types and Taxonomies
 */
require get_template_directory() . '/inc/posts-and-taxonomies.php';


 /* ACF Fields and Options Pages
 */
require get_template_directory() . '/inc/acf.php';

/**
 * Photography switch (image-free launch design).
 */
require get_template_directory() . '/inc/photography.php';

/**
 * Business details: opening hours, address and contact, with shortcodes and structured data.
 */
require get_template_directory() . '/inc/business-details.php';


 /* Basic WP Setup (remove comments, no gutenberg etc.)
 */
require get_template_directory() . '/inc/basic-wp-setup.php';

/* YOAST fix homepage title
 */
add_filter('wpseo_title', function($title) {
    if (is_front_page()) {
        return get_the_title() . ' - ' . get_bloginfo('name');
    }
    return $title;
});

/* Add waiver FAB
 */
function waiver_fab_enqueue() {
    wp_add_inline_style( 'wp-block-library', '
        
    ' );
}
add_action( 'wp_enqueue_scripts', 'waiver_fab_enqueue' );

function waiver_fab_html() {
    // Edited in Site Information > Floating Button.
    if ( ! get_field( 'fab_show', 'option' ) ) {
        return;
    }
    $text     = trim( (string) get_field( 'fab_text', 'option' ) );
    $icon_id  = (int) get_field( 'fab_icon', 'option' );
    $icon_url = $icon_id ? wp_get_attachment_image_url( $icon_id, 'medium' ) : '';
    $link     = get_field( 'fab_link', 'option' );
    $lightbox = trim( (string) get_field( 'fab_lightbox_url', 'option' ) );
    $url      = ! empty( $link['url'] ) ? $link['url'] : $lightbox;
    if ( ! $url || ! $text ) {
        return;
    }
    $label = ! empty( $link['title'] ) ? $link['title'] : $text;

    // Short wording repeats ("BOOK NOW • BOOK NOW •") so the ring stays
    // evenly filled instead of spreading a few letters far apart.
    $repeats = max( 1, (int) ceil( 14 / ( mb_strlen( $text ) + 3 ) ) );
    $ring    = implode( ' ', array_fill( 0, $repeats, esc_html( $text ) . ' &#8226;' ) ) . '&#160;';

    $attrs = 'class="waiver-fab" href="' . esc_url( $url ) . '" aria-label="' . esc_attr( $label ) . '"';
    if ( $lightbox ) {
        $attrs .= ' data-redpoint="lightbox" data-lightboxcolor="#F2BD24" data-lightboxurl="' . esc_url( $lightbox ) . '"';
    }
    if ( ! empty( $link['target'] ) ) {
        $attrs .= ' target="' . esc_attr( $link['target'] ) . '" rel="noopener"';
    }
    ?>
    <a <?= $attrs; ?>>
        <svg viewBox="0 0 120 120" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <defs>
                <path id="fab-text-circle"
                    d="M 60,60 m -38,0 a 38,38 0 1,1 76,0 a 38,38 0 1,1 -76,0"/>
            </defs>
            <?php /* textLength spreads any wording evenly around the whole circle. */ ?>
            <text font-size="16" font-weight="500" fill="black" letter-spacing="1">
                <textPath href="#fab-text-circle" startOffset="0%" textLength="234" lengthAdjust="spacing"><?= $ring; ?></textPath>
            </text>
            <?php if ( $icon_url ) : ?>
            <image href="<?= esc_url( $icon_url ); ?>" x="45" y="45" width="30" height="30" preserveAspectRatio="xMidYMid meet"/>
            <?php endif; ?>
        </svg>
    </a>
    <?php
}
add_action( 'wp_footer', 'waiver_fab_html' );