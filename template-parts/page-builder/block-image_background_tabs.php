<?php 

// block options
$is_flipped_columns = get_sub_field('flip_columns');
$is_dark = get_sub_field('colour_scheme');

$tabs = get_sub_field('tabs');

// Image or video for each tab. A tab without one gets a plain colour background
$tab_media = array();
if(is_array($tabs)):
    foreach($tabs as $tab):
        $tab_media[] = canyon_media_html($tab['image'] ?? 0, $tab['video_background'] ?? '');
    endforeach;
endif;
$is_plain = !array_filter($tab_media);

$tab_figure = function($media, $style = '') {
    return '<figure class="block-img-bg-t__bg' . ($media ? '' : ' block-img-bg-t__bg--plain') . '"' . $style . '>' . $media . '</figure>';
};

?>

<section class="block-img-bg block-img-bg-t<?php if($is_dark) echo ' block-img-bg--dark'; if($is_plain) echo ' block-img-bg-t--plain'; ?>">

<?php if(!$is_plain): ?><div class="gradient-bottom<?php if($is_dark) echo ' gradient-bottom--black'; ?>"></div><?php endif; ?>

    <div class="container">
        <div class="row main-row align-items-center<?php if($is_flipped_columns) echo ' flex-row-reverse'; ?>">
            <div class="col-md-9 col-lg-6 col-xl-5">
                <div class="block-img-bg-t__content">

                <?php while(have_rows('tabs')): the_row(); 
                    
                    //block content
                    $sub_title = get_sub_field('subtitle');
                    $button = get_sub_field('button');
                    
                    ?>

                    <div class="block-img-bg-t__tab" data-tab-image-html="<?= esc_attr($tab_figure($tab_media[get_row_index() - 1])); ?>">
                        <h2 class="block-img-bg__title mb-4"><?php the_sub_field('title'); ?></h2>
                        <?php if($sub_title): ?>
                            <div class="block-img-bg__sub-title large-body content-style">
                            <?= $sub_title; ?>
                            </div>
                        <?php endif; ?>
                        <?php if($button): ?>
                            <a class="btn mt-4<?php if($is_dark) echo ' btn--inverse'  ?>" href="<?= $button['url']; ?>" target="<?= $button['target'] ? $button['target'] : '_self'; ?>"><?= $button['title']; ?></a>
                        <?php endif; ?>
                    </div>

                <?php endwhile; ?>

                </div>
            </div>

            <div class="block-img-bg-t__toggles">
                <div class="container">
                    <div class="row justify-content-center align-items-end flex-nowrap">
                        <?php while(have_rows('tabs')): the_row(); ?>
                            <p class="d-inline-block mx-3 mb-0 col" data-toggle-bg-t-content="<?= get_row_index(); ?>"><?= get_sub_field('title'); ?></p>
                        <?php endwhile; ?>
                    </div>
                    <div class="block-img-bg-t__indicator">
                        <div class="block-img-bg-t__marker"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?= $tab_figure($tab_media[0] ?? '', ' style="opacity: 1;"'); ?>

</section>