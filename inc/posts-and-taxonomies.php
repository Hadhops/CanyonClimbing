<?php


/*
* File to keep all posts and taxonomies in
*/

add_action( 'init', 'cp_change_post_object' );
// Change dashboard Posts to News
function cp_change_post_object() {
    $get_post_type = get_post_type_object('post');
    $labels = $get_post_type->labels;
        $labels->name = 'News';
        $labels->singular_name = 'News';
        $labels->add_new = 'Add News';
        $labels->add_new_item = 'Add News';
        $labels->edit_item = 'Edit News';
        $labels->new_item = 'News';
        $labels->view_item = 'View News';
        $labels->search_items = 'Search News';
        $labels->not_found = 'No News found';
        $labels->not_found_in_trash = 'No News found in Trash';
        $labels->all_items = 'All News';
        $labels->menu_name = 'News';
        $labels->name_admin_bar = 'News';
}


// Register Custom Event
function events_post_type_generate() {

	$labels = array(
		'name'                  => _x( 'Events', 'Event General Name', 'canyon' ),
		'singular_name'         => _x( 'Event', 'Event Singular Name', 'canyon' ),
		'menu_name'             => __( 'Events', 'canyon' ),
		'name_admin_bar'        => __( 'Event', 'canyon' ),
		'archives'              => __( 'Item Archives', 'canyon' ),
		'parent_item_colon'     => __( 'Parent Item:', 'canyon' ),
		'all_items'             => __( 'All Items', 'canyon' ),
		'add_new_item'          => __( 'Add New Item', 'canyon' ),
		'add_new'               => __( 'Add New', 'canyon' ),
		'new_item'              => __( 'New Item', 'canyon' ),
		'edit_item'             => __( 'Edit Item', 'canyon' ),
		'update_item'           => __( 'Update Item', 'canyon' ),
		'view_item'             => __( 'View Item', 'canyon' ),
		'search_items'          => __( 'Search Item', 'canyon' ),
		'not_found'             => __( 'Not found', 'canyon' ),
		'not_found_in_trash'    => __( 'Not found in Trash', 'canyon' ),
		'featured_image'        => __( 'Featured Image', 'canyon' ),
		'set_featured_image'    => __( 'Set featured image', 'canyon' ),
		'remove_featured_image' => __( 'Remove featured image', 'canyon' ),
		'use_featured_image'    => __( 'Use as featured image', 'canyon' ),
		'insert_into_item'      => __( 'Insert into item', 'canyon' ),
		'uploaded_to_this_item' => __( 'Uploaded to this item', 'canyon' ),
		'items_list'            => __( 'Items list', 'canyon' ),
		'items_list_navigation' => __( 'Items list navigation', 'canyon' ),
		'filter_items_list'     => __( 'Filter items list', 'canyon' ),
	);
	$rewrite = array(
		'slug'                  => 'events',
		'with_front'            => false,
		'pages'                 => true,
		'feeds'                 => true,
	);
	$args = array(
		'label'                 => __( 'Event', 'canyon' ),
		'description'           => __( 'Events', 'canyon' ),
		'labels'                => $labels,
		'supports'              => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions', ),
		'taxonomies'            => array( 'events_categories' ),
		'hierarchical'          => true,
		'public'                => true,
		'show_ui'               => true,
		'show_in_menu'          => true,
		'menu_position'         => 20,
		'menu_icon'             => 'dashicons-calendar',
		'show_in_admin_bar'     => true,
		'show_in_nav_menus'     => true,
		'can_export'            => true,
		'has_archive'           => true,
		'exclude_from_search'   => false,
		'publicly_queryable'    => true,
		'rewrite'               => $rewrite,
		'capability_type'       => 'post',
	);
	register_post_type( 'events', $args );

}
add_action( 'init', 'events_post_type_generate', 0 );



// Register Custom Event Category
function events_cat_taxonomy() {

	$labels = array(
		'name'                       => _x( 'Event Categories', 'Event Category General Name', 'canyon' ),
		'singular_name'              => _x( 'Event Category', 'Event Category Singular Name', 'canyon' ),
		'menu_name'                  => __( 'Event Category', 'canyon' ),
		'all_items'                  => __( 'All Items', 'canyon' ),
		'parent_item'                => __( 'Parent Item', 'canyon' ),
		'parent_item_colon'          => __( 'Parent Item:', 'canyon' ),
		'new_item_name'              => __( 'New Item Name', 'canyon' ),
		'add_new_item'               => __( 'Add New Item', 'canyon' ),
		'edit_item'                  => __( 'Edit Item', 'canyon' ),
		'update_item'                => __( 'Update Item', 'canyon' ),
		'view_item'                  => __( 'View Item', 'canyon' ),
		'separate_items_with_commas' => __( 'Separate items with commas', 'canyon' ),
		'add_or_remove_items'        => __( 'Add or remove items', 'canyon' ),
		'choose_from_most_used'      => __( 'Choose from the most used', 'canyon' ),
		'popular_items'              => __( 'Popular Items', 'canyon' ),
		'search_items'               => __( 'Search Items', 'canyon' ),
		'not_found'                  => __( 'Not Found', 'canyon' ),
		'no_terms'                   => __( 'No items', 'canyon' ),
		'items_list'                 => __( 'Items list', 'canyon' ),
		'items_list_navigation'      => __( 'Items list navigation', 'canyon' ),
	);
	$args = array(
		'labels'                     => $labels,
		'hierarchical'               => true,
		'public'                     => true,
		'show_ui'                    => true,
		'show_admin_column'          => true,
		'show_in_nav_menus'          => true,
		'show_tagcloud'              => true,
	);
	register_taxonomy( 'events_categories', array( 'events' ), $args );

}
add_action( 'init', 'events_cat_taxonomy', 0 );



// Register Custom Post Type Programs
// (This was the Publications post type. The existing items and settings are
// moved across once by canyon_migrate_publications_to_programs() below.)
function programs_post_type_generate() {

	$labels = array(
		'name'                  => _x( 'Programs', 'Program General Name', 'canyon' ),
		'singular_name'         => _x( 'Program', 'Program Singular Name', 'canyon' ),
		'menu_name'             => __( 'Programs', 'canyon' ),
		'name_admin_bar'        => __( 'Program', 'canyon' ),
		'archives'              => __( 'Program Archives', 'canyon' ),
		'parent_item_colon'     => __( 'Parent Program:', 'canyon' ),
		'all_items'             => __( 'All Programs', 'canyon' ),
		'add_new_item'          => __( 'Add New Program', 'canyon' ),
		'add_new'               => __( 'Add New', 'canyon' ),
		'new_item'              => __( 'New Program', 'canyon' ),
		'edit_item'             => __( 'Edit Program', 'canyon' ),
		'update_item'           => __( 'Update Program', 'canyon' ),
		'view_item'             => __( 'View Program', 'canyon' ),
		'search_items'          => __( 'Search Programs', 'canyon' ),
		'not_found'             => __( 'No programs found', 'canyon' ),
		'not_found_in_trash'    => __( 'No programs found in Trash', 'canyon' ),
		'featured_image'        => __( 'Featured Image', 'canyon' ),
		'set_featured_image'    => __( 'Set featured image', 'canyon' ),
		'remove_featured_image' => __( 'Remove featured image', 'canyon' ),
		'use_featured_image'    => __( 'Use as featured image', 'canyon' ),
		'insert_into_item'      => __( 'Insert into program', 'canyon' ),
		'uploaded_to_this_item' => __( 'Uploaded to this program', 'canyon' ),
		'items_list'            => __( 'Programs list', 'canyon' ),
		'items_list_navigation' => __( 'Programs list navigation', 'canyon' ),
		'filter_items_list'     => __( 'Filter programs list', 'canyon' ),
	);
	$rewrite = array(
		'slug'                  => 'programs',
		'with_front'            => false,
		'pages'                 => true,
		'feeds'                 => true,
	);
	$args = array(
		'label'                 => __( 'Program', 'canyon' ),
		'description'           => __( 'Programs', 'canyon' ),
		'labels'                => $labels,
		'supports'              => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions', ),
		'hierarchical'          => true,
		'public'                => true,
		'show_ui'               => true,
		'show_in_menu'          => true,
		'menu_position'         => 20,
		'menu_icon'             => 'dashicons-groups',
		'show_in_admin_bar'     => true,
		'show_in_nav_menus'     => true,
		'can_export'            => true,
		// No archive: the "Programs" page owns /programs/ and lists them with a
		// Post List block. Single programs live at /programs/<name>/.
		'has_archive'           => false,
		'exclude_from_search'   => false,
		'publicly_queryable'    => true,
		'rewrite'               => $rewrite,
		'capability_type'       => 'post',
	);
	register_post_type( 'programs', $args );

}
add_action( 'init', 'programs_post_type_generate', 0 );


/**
 * One-off move from the old Publications post type to Programs.
 *
 * Runs once per site (local, staging, live) the first time this code loads
 * there, then records that it has run. It moves any Publications items to
 * Programs, points Post List blocks that listed Publications at Programs, and
 * refreshes permalinks so /programs/<name>/ resolves.
 */
function canyon_migrate_publications_to_programs() {
	if ( get_option( 'canyon_programs_migrated' ) ) {
		return;
	}

	global $wpdb;

	$wpdb->update( $wpdb->posts, array( 'post_type' => 'programs' ), array( 'post_type' => 'publications' ) );

	$wpdb->query( $wpdb->prepare(
		"UPDATE {$wpdb->postmeta} SET meta_value = %s WHERE meta_value = %s AND meta_key LIKE %s",
		'programs',
		'publications',
		$wpdb->esc_like( 'page_builder_' ) . '%' . $wpdb->esc_like( '_post_type' )
	) );

	flush_rewrite_rules( false );
	update_option( 'canyon_programs_migrated', 1 );
}
add_action( 'init', 'canyon_migrate_publications_to_programs', 20 );


/**
 * The Post List block's "Post Type" choices, kept in code so they match the
 * post types the theme registers (the copy saved in the database still lists
 * the removed Wyverns and Publications types).
 */
function canyon_post_list_post_type_choices( $field ) {
	$field['choices'] = array(
		'post'     => 'News',
		'events'   => 'Events',
		'programs' => 'Programs',
	);
	return $field;
}
add_filter( 'acf/load_field/name=post_type', 'canyon_post_list_post_type_choices' );
