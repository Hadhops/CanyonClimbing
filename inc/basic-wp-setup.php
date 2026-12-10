<?php
/**
 * Canyon Theme Wordpress Setup
 *
 * @package Canyon
 */

//No Gutenberg
add_filter('use_block_editor_for_post', '__return_false', 10);

// Don't load Gutenberg-related stylesheets.
add_action( 'wp_enqueue_scripts', 'remove_block_css', 100 );
function remove_block_css() {
    wp_dequeue_style( 'wp-block-library' ); // WordPress core
    wp_dequeue_style( 'wp-block-library-theme' ); // WordPress core
    wp_dequeue_style( 'wc-block-style' ); // WooCommerce
    wp_dequeue_style( 'storefront-gutenberg-blocks' ); // Storefront theme
}


//remove emojis

remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
add_filter( 'emoji_svg_url', '__return_false' );


//No Comments
// Removes comments from admin menu
add_action( 'admin_menu', 'my_remove_admin_menus' );
function my_remove_admin_menus() {
    remove_menu_page( 'edit-comments.php' );
}
// Removes comments from post and pages
add_action('init', 'remove_comment_support', 100);

function remove_comment_support() {
    remove_post_type_support( 'post', 'comments' );
    remove_post_type_support( 'page', 'comments' );
}
// Removes comments from admin bar
function mytheme_admin_bar_render() {
    global $wp_admin_bar;
    $wp_admin_bar->remove_menu('comments');
}
add_action( 'wp_before_admin_bar_render', 'mytheme_admin_bar_render' );



//custom exceprt
function new_excerpt_more( $more ) {
    return '...';
}
add_filter('excerpt_more', 'new_excerpt_more');

//Remove prefix from archive title
add_filter( 'get_the_archive_title', function ($title) {    
    if ( is_category() ) {    
            $title = single_cat_title( '', false );    
        } elseif ( is_tag() ) {    
            $title = single_tag_title( '', false );    
        } elseif ( is_author() ) {    
            $title = '<span class="vcard">' . get_the_author() . '</span>' ;    
        } elseif ( is_tax() ) { //for custom post types
            $title = sprintf( __( '%1$s' ), single_term_title( '', false ) );
        } elseif ( is_post_type_archive() ) {
            $title = post_type_archive_title( '', false );
    	}  

    return $title;    
});

/**
 * Remove the Widgets submenu page.
 */
function wpdocs_adjust_the_wp_menu() {
    $page = remove_submenu_page( 'themes.php', 'widgets.php' );
    // $page[0] is the menu title
    // $page[1] is the minimum level or capability required
    // $page[2] is the URL to the item's file
}
add_action( 'admin_menu', 'wpdocs_adjust_the_wp_menu', 999 );


// Disable REST API link tag
remove_action('wp_head', 'rest_output_link_wp_head', 10);

// Disable oEmbed Discovery Links
remove_action('wp_head', 'wp_oembed_add_discovery_links', 10);

// Disable REST API link in HTTP headers
remove_action('template_redirect', 'rest_output_link_header', 11, 0);

//remove remote access and pingback
function removeHeadLinks() {
    remove_action('wp_head', 'rsd_link');
    remove_action('wp_head', 'wlwmanifest_link');
}
add_action('init', 'removeHeadLinks');

//set defualt editor window image size
function custom_image_size() {
    // Set default values for the upload media box
    update_option('image_default_align', 'center' );
    update_option('image_default_size', 'full' );

}
add_action('after_setup_theme', 'custom_image_size');

// Move Yoast to bottom
function yoasttobottom() {
	return 'low';
}
add_filter( 'wpseo_metabox_prio', 'yoasttobottom');

//stop theme editing
define( 'DISALLOW_FILE_EDIT', true );
// define( 'DISALLOW_FILE_MODS', true );

function remove_h1_from_heading($args) {
	// Just omit h1 from the list
	$args['block_formats'] = 'Paragraph=p;Heading 2=h2;Heading 3=h3;Heading 4=h4;Heading 5=h5;Heading 6=h6;Pre=pre';
	return $args;
}
add_filter('tiny_mce_before_init', 'remove_h1_from_heading' );

//add format selector
add_filter( 'mce_buttons_2', 'fb_mce_editor_buttons' );
function fb_mce_editor_buttons( $buttons ) {
    
    array_unshift( $buttons, 'styleselect' );
    return $buttons;
}

function qu_tinymce_formatting( $settings ) {
    $style_formats = array(
        array(
            'title'   => 'Small',
            'block'   => 'p',
            'classes' => 'small',
            'wrapper' => false,
        ),
        array(
            'title'   => 'Large paragraph',
            'block'   => 'p',
            'classes' => 'large-body',
            'wrapper' => false,
        ),
    );
    $settings['style_formats'] = json_encode( $style_formats );

    // Preview the custom styles inside the editor as well.
    $preview_css = '.large-body{font-size:24px;line-height:130%;}';
    $settings['content_style'] = isset( $settings['content_style'] ) ? $settings['content_style'] . ' ' . $preview_css : $preview_css;

    return $settings;
}
add_filter( 'tiny_mce_before_init', 'qu_tinymce_formatting' );



/**
 * Show the Formats menu (Small, Large paragraph) on the first row of every
 * ACF wysiwyg toolbar. ACF's Full toolbar puts it on the second row, which
 * stays hidden until the toolbar toggle is clicked, and its Basic toolbar
 * leaves it out entirely.
 */
function canyon_acf_toolbar_formats( $toolbars ) {
	foreach ( $toolbars as $name => $rows ) {
		// take it off any row it is already on
		foreach ( $rows as $i => $buttons ) {
			$toolbars[ $name ][ $i ] = array_values( array_diff( $buttons, array( 'styleselect' ) ) );
		}

		// then add it to row 1, straight after the Paragraph dropdown if present
		$row = isset( $toolbars[ $name ][1] ) ? $toolbars[ $name ][1] : array();
		$at  = array_search( 'formatselect', $row, true );
		array_splice( $row, false === $at ? 0 : $at + 1, 0, 'styleselect' );
		$toolbars[ $name ][1] = $row;
	}
	return $toolbars;
}
add_filter( 'acf/fields/wysiwyg/toolbars', 'canyon_acf_toolbar_formats' );
