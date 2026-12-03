<?php

$date = get_field('year_awarded')?: get_the_date('F j, Y');

$has_photography = canyon_has_photography();

$tile_class = 'block-post_list__tile news-tile';
// Add post type specific class
$tile_class .= ' news-tile--' . get_post_type();
if(!$has_photography) $tile_class .= ' news-tile--type';

$link = get_post_type() == 'publications' ? get_field('publication_file') : get_permalink();

$excerpt = get_post_type() == 'publications' ? '<p class="mt-3">' . get_the_excerpt() . '</p>' : '';

$extra_link_text = get_post_type() == 'publications' ? '<p class="text-decoration-underline mt-2">View Publication</p>' : '';

// Eyebrow label for the typographic design: "01 / Category" or "01 / Event".
$index = isset($args['index']) ? (int) $args['index'] : 0;
$categories = get_post_type() == 'post' ? get_the_category() : array();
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
                <?= $excerpt; ?>
                <p class="mt-2"><?= $date ?></p>
                <?= $extra_link_text; ?>
            </div>
        <?php else: ?>
            <hr class="type-rule">
            <p class="eyebrow"><?= esc_html($eyebrow); ?></p>
            <p class="news-tile__heading"><?php the_title(); ?></p>
            <?= $excerpt; ?>
            <span class="news-tile__footer">
                <span><?= $date ?></span>
                <span class="type-arrow" aria-hidden="true"></span>
            </span>
        <?php endif; ?>
    </a>
</div>
