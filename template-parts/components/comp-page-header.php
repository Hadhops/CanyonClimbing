<?php 

/*
Titles
*/

$title = get_the_title();

//check for archive
$title = is_archive() ? get_the_archive_title() : $title;
//check for search
$title = is_search() ? "Search Results" : $title;
//check for news home
$title = is_home() ? single_post_title('', false) : $title;
//check for 404
$title = is_404() ? '404 page not found' : $title;

$title = get_field('title_override') ?: $title;


//Header type
$is_small_header = get_field('plain_header') || is_singular( array('post', 'programs') ) || is_home() || is_archive() || is_search() || is_404();


/*
Image or video. Small headers never show one, so posts, archives and pages
with Plain Header on always use the typographic header.
*/
$img_html = '';
if(!$is_small_header):
    // The image is cropped to fill its space, so it is often drawn wider than that
    // space and needs a larger file than the width suggests
    $img_attr = array('loading' => 'eager', 'fetchpriority' => 'high');
    $img_attr['sizes'] = is_front_page()
        ? '(max-width: 767px) 250vw, (max-width: 1199px) 160vw, 100vw'
        : '(max-width: 767px) 110vw, (max-width: 1199px) 80vw, 55vw';
    $img_html = canyon_media_html(get_post_thumbnail_id(), get_field('header_video'), $img_attr);
endif;


/*
Text, with any image or video behind it on the home page and beside it on other
pages. Styles and the image-free design are in _bb-sass/no-photography.scss.
*/
$site_name = get_bloginfo('name');
$parent_id = wp_get_post_parent_id(get_the_ID());

if(is_front_page()):
    $eyebrow = 'Welcome to ' . $site_name;
elseif(is_singular() && $parent_id && !is_home()):
    $eyebrow = get_the_title($parent_id);
else:
    $eyebrow = $site_name;
endif;

$type_class = 'type-header';
if($is_small_header) $type_class .= ' type-header--small';
if(is_front_page()) $type_class .= ' type-header--home';
if($img_html) $type_class .= is_front_page() ? ' type-header--photo' : ' type-header--split';
?>

<section class="<?= $type_class; ?>">
    <?php if($img_html): ?>
        <div class="type-header__media"><?= $img_html; ?></div>
    <?php endif; ?>
    <div class="container">
        <p class="eyebrow"><?= esc_html($eyebrow); ?></p>
        <hr class="type-rule">
        <h1 class="type-header__title"><?= $title; ?></h1>
        <?php $subHeading = get_field('sub_heading');
        if($subHeading): ?>
            <p class="type-header__sub"><?= $subHeading; ?></p>
        <?php endif; ?>
        <hr class="type-rule type-header__rule-bottom">
    </div>
</section>
