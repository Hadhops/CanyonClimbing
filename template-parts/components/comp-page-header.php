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
$is_wide_header = get_field('is_wide_header');
$is_centered_header = get_field('is_centered_header');


//section class
$section_class = 'page-header';
if($is_wide_header) $section_class .= ' page-header--wide';
if($is_centered_header) $section_class .= ' page-header--centered';


/*
Image or video. Small headers never show one, so posts, archives and pages
with Plain Header on always use the typographic header.
*/
$img_html = '';
if(!$is_small_header):
    // The home hero crops the image to fill its space, so on small screens it is
    // drawn wider than the screen and needs a larger file than the width suggests
    $img_attr = array('loading' => 'eager', 'fetchpriority' => 'high');
    if(is_front_page()) $img_attr['sizes'] = '(max-width: 767px) 250vw, (max-width: 1199px) 160vw, 100vw';
    $img_html = canyon_media_html(get_post_thumbnail_id(), get_field('header_video'), $img_attr);
endif;


/*
Typographic header (image-free design, see inc/photography.php). The home page
always uses it, with any image or video behind the text, or below the headline on phones.
*/
if(!$img_html || is_front_page()):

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
    if($img_html) $type_class .= ' type-header--photo';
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

    <?php return;
endif;

?>

<section class="<?= $section_class; ?>">
    <div class="page-header__img">
        <?= $img_html; ?>
    </div>
	<div class="container">
        <div class="row align-items-center">
			<div class="col-12 col-md-6">
				<h1 class="text-black"><?= $title; ?></h1>
                <?php 
                        $subHeading = get_field('sub_heading'); 
                        if ($subHeading) {
                            echo '<p class="text-black fs-2 my-4">' . $subHeading . '</p>'; 
                        }
                        ?>
			</div>
		</div>
	</div>

</section>