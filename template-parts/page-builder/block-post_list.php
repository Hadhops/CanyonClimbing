<?php 

$title = get_sub_field('title');
$subtitle = get_sub_field('subtitle');
$post_type = get_sub_field('post_type');
$category = get_sub_field('category');
$program_cat = get_sub_field('program_category');
$posts_per_page = get_sub_field('number_of_posts');

$args = array(
	'posts_per_page'	=> $posts_per_page?: 3,
	'post_type'		=> $post_type
);

$link = get_post_type_archive_link( $post_type );

// Post types without an archive (Programs) are listed on a page of the same
// slug instead, e.g. the Programs page at /programs/.
if( ! $link ) {
    $post_type_object = get_post_type_object( $post_type );
    $slug = ( $post_type_object && ! empty( $post_type_object->rewrite['slug'] ) ) ? $post_type_object->rewrite['slug'] : $post_type;
    $listing_page = get_page_by_path( $slug );
    if( $listing_page && 'publish' === $listing_page->post_status ) $link = get_permalink( $listing_page );
}

if($post_type == 'post' && is_array($category) && $category){
    $args['tax_query'] = array( array (
        'taxonomy' => 'category',
        'field' => 'term_id',
        'terms' => $category,
    ));

    // WP_Error if the term has since been deleted - keep the archive link then
    $term_link = get_term_link( $category[0], 'category' );
    if( ! is_wp_error( $term_link ) ) $link = $term_link;

} else if($post_type == 'programs' && is_array($program_cat) && $program_cat){
    $args['tax_query'] = array( array (
        'taxonomy' => 'program_categories',
        'field' => 'term_id',
        'terms' => $program_cat,
    ));

    // With one category ticked, View all goes to that category's page.
    if( count( $program_cat ) === 1 ) {
        $term_link = get_term_link( (int) $program_cat[0], 'program_categories' );
        if( ! is_wp_error( $term_link ) ) $link = $term_link;
    }
}

$query = new WP_Query($args);

// Only offer "View all" when there is more to see than this block shows,
// and never as a link back to the page it is on.
$show_view_all = $link
    && $query->found_posts > $query->post_count
    && untrailingslashit( $link ) !== untrailingslashit( get_permalink( get_queried_object_id() ) );

?>

<?php if( $query->have_posts() ): ?>
<section class="block-post_list">
    <div class="container">
        <div class="row align-items-center justify-content-center">

            <div class="col-12">
                <div class="row align-items-start justify-content-left">

                    <div class="col-12 mb-4">
                        <h2><?= $title; ?></h2>
                        <p><?= $subtitle; ?></p>
                    </div>
                    <div class="w-100"></div>
                    <?php while( $query->have_posts() ) : $query->the_post(); 
                    get_template_part( 'template-parts/components/comp', 'news-tile', array( 'index' => $query->current_post + 1 ) );
                    endwhile; ?>
                    <?php if($show_view_all): ?>
                    <div class="col-12 text-center text-md-end">
                        <a href="<?= esc_url( $link ); ?>" class="btn">View all</a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>

</section>

<?php endif; ?>

<?php wp_reset_postdata();	 // Restore global post data stomped by the_post(). ?>