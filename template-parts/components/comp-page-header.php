<?php 

/*
Images
*/

//default
$img_id = get_post_thumbnail_id()?: get_post_thumbnail_id(get_option( 'page_on_front' ));


$img_html = canyon_has_photography() ? wp_get_attachment_image($img_id, 'full') : '';

//video replaces image
if(get_field("header_video") && canyon_has_photography()):
	$placeholder = get_the_post_thumbnail_url() ?: get_the_post_thumbnail_url(get_option( 'page_on_front' ), 'full');

    $video_html = '<video preload="none" playsinline autoplay muted loop poster="' . $placeholder . '">
    <source src="' . get_field("header_video") . '" type="video/mp4">
    </video>';
    $img_html = $video_html;
endif;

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
$is_small_header = get_field('plain_header') || is_singular( array('post', 'events', 'programs') ) || is_home() || is_archive() || is_search() || is_404();
$is_wide_header = get_field('is_wide_header');
$is_centered_header = get_field('is_centered_header');


//section class
$section_class = 'page-header';
if($is_small_header) $section_class .= ' page-header--plain';
if($is_wide_header) $section_class .= ' page-header--wide';
if($is_centered_header) $section_class .= ' page-header--centered';


/*
Typographic header (image-free design, see inc/photography.php)
*/
if(!canyon_has_photography()):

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
    ?>

    <section class="<?= $type_class; ?>">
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
    <?php if(!$is_small_header): ?>
        <div class="page-header__img">
            <?= $img_html; ?>
        </div>
    <?php endif; ?>
	<div class="container">
        <?php if ( is_front_page() || is_home() ) { ?>
		<div class="row align-items-center justify-content-center">
			<div class="col-12 col-md-4 col-l-5">
				<h1 <?php if(!$is_small_header) echo 'class="text-black"'; ?> ><?= $title; ?></h1>
                <?php 
                        $subHeading = get_field('sub_heading'); 
                        if ($subHeading) {
                            echo '<p class="text-black text-center fs-4">' . $subHeading . '</p>'; 
                        }
                        ?>
			</div>
		</div>
        <?php } else { ?>
        <div class="row align-items-center">
			<div class="col-12 col-md-6">
				<h1 <?php if(!$is_small_header) echo 'class="text-black"'; ?> ><?= $title; ?></h1>
                <?php 
                        $subHeading = get_field('sub_heading'); 
                        if ($subHeading) {
                            echo '<p class="text-black fs-2 my-4">' . $subHeading . '</p>'; 
                        }
                        ?>
			</div>
		</div>
        <?php } ?>
	</div>

</section>