<?php

$date = get_the_date('F j, Y');

$has_photography = canyon_has_photography();

$tile_class = 'block-post_list__tile news-tile';
// Add post type specific class
$tile_class .= ' news-tile--' . get_post_type();
if(!$has_photography) $tile_class .= ' news-tile--type';

$link = get_permalink();

// Eyebrow label for the typographic design: "01 / Category", falling back to
// the post type name ("01 / Program") when a program has no category.
$index = isset($args['index']) ? (int) $args['index'] : 0;
$categories = array();
if( get_post_type() == 'post' ) {
    $categories = get_the_category();
} elseif( get_post_type() == 'programs' ) {
    $program_terms = get_the_terms( get_the_ID(), 'program_categories' );
    if( is_array( $program_terms ) ) $categories = $program_terms;
}
$post_type_object = get_post_type_object(get_post_type());
$label = $categories ? $categories[0]->name : ($post_type_object ? $post_type_object->labels->singular_name : '');
$eyebrow = $index ? canyon_index($index) . ' / ' . $label : $label;

?>

<div class="col-lg-4 col-md-6 col-12 mb-4">
    <a href="<?= $link; ?>" class="<?= $tile_class; ?>">
        <?php if($has_photography): ?>
            <?php the_post_thumbnail(); ?>
            <div class="news-tile__title">
                <p class="large-body"><?php the_title(); ?></p>
                <p class="mt-2"><?= $date ?></p>
            </div>
        <?php else: ?>
            <hr class="type-rule">
            <p class="eyebrow"><?= esc_html($eyebrow); ?></p>
            <p class="news-tile__heading"><?php the_title(); ?></p>
            <span class="news-tile__footer">
                <span><?= $date ?></span>
                <span class="type-arrow" aria-hidden="true"></span>
            </span>
        <?php endif; ?>
    </a>
</div>
