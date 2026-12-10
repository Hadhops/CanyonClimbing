<?php


/*
* File to keep all posts and taxonomies in
*/

add_action( 'init', 'cp_change_post_object' );
// Change dashboard Posts to News and events
function cp_change_post_object() {
    $get_post_type = get_post_type_object('post');
    $labels = $get_post_type->labels;
        $labels->name = 'News and events';
        $labels->singular_name = 'News and events post';
        $labels->add_new = 'Add New';
        $labels->add_new_item = 'Add News or Event';
        $labels->edit_item = 'Edit News or Event';
        $labels->new_item = 'News or Event';
        $labels->view_item = 'View News or Event';
        $labels->view_items = 'View News and events';
        $labels->search_items = 'Search News and events';
        $labels->not_found = 'No news or events found';
        $labels->not_found_in_trash = 'No news or events found in Trash';
        $labels->all_items = 'All News and events';
        $labels->archives = 'News and events';
        $labels->menu_name = 'News and events';
        $labels->name_admin_bar = 'News or Event';
}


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


// Register Program Categories
function program_categories_taxonomy() {

	$labels = array(
		'name'                       => _x( 'Program Categories', 'Program Category General Name', 'canyon' ),
		'singular_name'              => _x( 'Program Category', 'Program Category Singular Name', 'canyon' ),
		'menu_name'                  => __( 'Categories', 'canyon' ),
		'all_items'                  => __( 'All Program Categories', 'canyon' ),
		'parent_item'                => __( 'Parent Category', 'canyon' ),
		'parent_item_colon'          => __( 'Parent Category:', 'canyon' ),
		'new_item_name'              => __( 'New Program Category Name', 'canyon' ),
		'add_new_item'               => __( 'Add New Program Category', 'canyon' ),
		'edit_item'                  => __( 'Edit Program Category', 'canyon' ),
		'update_item'                => __( 'Update Program Category', 'canyon' ),
		'view_item'                  => __( 'View Program Category', 'canyon' ),
		'search_items'               => __( 'Search Program Categories', 'canyon' ),
		'not_found'                  => __( 'No program categories found', 'canyon' ),
		'no_terms'                   => __( 'No program categories', 'canyon' ),
		'items_list'                 => __( 'Program categories list', 'canyon' ),
		'items_list_navigation'      => __( 'Program categories list navigation', 'canyon' ),
		'back_to_items'              => __( 'Back to program categories', 'canyon' ),
	);
	$args = array(
		'labels'                     => $labels,
		'hierarchical'               => true,
		'public'                     => true,
		'show_ui'                    => true,
		'show_admin_column'          => true,
		'show_in_nav_menus'          => true,
		'show_in_rest'               => true,
		'show_tagcloud'              => false,
		// Not /programs/<category>/, which would clash with single programs.
		'rewrite'                    => array( 'slug' => 'program-category', 'with_front' => false ),
	);
	register_taxonomy( 'program_categories', array( 'programs' ), $args );

}
add_action( 'init', 'program_categories_taxonomy', 0 );


/**
 * The starting set of program categories, created once per site so staging
 * and live get them too. Editors can rename, add or remove them afterwards.
 */
function canyon_seed_program_categories() {
	if ( get_option( 'canyon_program_categories_seeded' ) ) {
		return;
	}
	$categories = array(
		'climbing-courses'          => 'Climbing courses',
		'yoga-fitness-and-mobility' => 'Yoga, fitness and mobility',
		'youth-programs'            => 'Youth programs',
		'social-sessions'           => 'Social sessions',
		'group-bookings'            => 'Group bookings',
	);
	foreach ( $categories as $slug => $name ) {
		if ( ! term_exists( $slug, 'program_categories' ) ) {
			wp_insert_term( $name, 'program_categories', array( 'slug' => $slug ) );
		}
	}
	flush_rewrite_rules( false );
	update_option( 'canyon_program_categories_seeded', 1 );
}
add_action( 'init', 'canyon_seed_program_categories', 20 );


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
 * the removed Wyverns, Publications and Events types).
 */
function canyon_post_list_post_type_choices( $field ) {
	$field['choices'] = array(
		'post'     => 'News and events',
		'programs' => 'Programs',
	);
	return $field;
}
add_filter( 'acf/load_field/name=post_type', 'canyon_post_list_post_type_choices' );


/**
 * One-off move from the old Events post type to News and events (posts).
 *
 * Runs once per site the first time this code loads there, then records that
 * it has run. Each event becomes a post in an "Events" category, so nothing is
 * lost. Post List blocks that listed events list News and events instead, the
 * empty event categories are removed and permalinks are refreshed.
 */
function canyon_migrate_events_to_posts() {
	if ( get_option( 'canyon_events_migrated' ) ) {
		return;
	}

	global $wpdb;

	$event_ids = $wpdb->get_col( "SELECT ID FROM {$wpdb->posts} WHERE post_type = 'events'" );
	if ( $event_ids ) {
		$term = term_exists( 'events', 'category' );
		if ( ! $term ) {
			$term = wp_insert_term( 'Events', 'category', array( 'slug' => 'events' ) );
		}
		$term_id = is_array( $term ) ? (int) $term['term_id'] : (int) $term;

		foreach ( $event_ids as $id ) {
			$wpdb->update( $wpdb->posts, array( 'post_type' => 'post' ), array( 'ID' => $id ) );
			clean_post_cache( $id );
			if ( $term_id ) {
				wp_set_post_terms( $id, array( $term_id ), 'category', false );
			}
		}
	}

	$wpdb->query( $wpdb->prepare(
		"UPDATE {$wpdb->postmeta} SET meta_value = %s WHERE meta_value = %s AND meta_key LIKE %s",
		'post',
		'events',
		$wpdb->esc_like( 'page_builder_' ) . '%' . $wpdb->esc_like( '_post_type' )
	) );

	// The events_categories taxonomy is no longer registered, so remove its
	// terms directly.
	$term_ids = $wpdb->get_col( "SELECT term_id FROM {$wpdb->term_taxonomy} WHERE taxonomy = 'events_categories'" );
	if ( $term_ids ) {
		$tt_ids = $wpdb->get_col( "SELECT term_taxonomy_id FROM {$wpdb->term_taxonomy} WHERE taxonomy = 'events_categories'" );
		$wpdb->query( "DELETE FROM {$wpdb->term_relationships} WHERE term_taxonomy_id IN (" . implode( ',', array_map( 'intval', $tt_ids ) ) . ')' );
		$wpdb->query( "DELETE FROM {$wpdb->term_taxonomy} WHERE taxonomy = 'events_categories'" );
		foreach ( $term_ids as $tid ) {
			if ( ! $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$wpdb->term_taxonomy} WHERE term_id = %d", $tid ) ) ) {
				$wpdb->delete( $wpdb->terms, array( 'term_id' => (int) $tid ) );
				$wpdb->delete( $wpdb->termmeta, array( 'term_id' => (int) $tid ) );
			}
		}
	}

	flush_rewrite_rules( false );
	update_option( 'canyon_events_migrated', 1 );
}
add_action( 'init', 'canyon_migrate_events_to_posts', 20 );


/**
 * Old Events URLs: /events/<name>/ goes to the post it became, and /events/
 * or a name that no longer exists goes to the News and events page.
 */
function canyon_redirect_old_events_urls() {
	if ( ! is_404() ) {
		return;
	}
	$path = trim( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' );
	if ( ! preg_match( '#^events(?:/([^/]+))?#', $path, $m ) ) {
		return;
	}
	$target = '';
	if ( ! empty( $m[1] ) ) {
		$found = get_posts( array( 'name' => sanitize_title( $m[1] ), 'post_type' => 'post', 'post_status' => 'publish', 'numberposts' => 1 ) );
		if ( $found ) {
			$target = get_permalink( $found[0] );
		}
	}
	if ( ! $target && get_option( 'page_for_posts' ) ) {
		$target = get_permalink( get_option( 'page_for_posts' ) );
	}
	if ( $target ) {
		wp_safe_redirect( $target, 301 );
		exit;
	}
}
add_action( 'template_redirect', 'canyon_redirect_old_events_urls' );
