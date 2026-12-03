<?php 

$has_photography = canyon_has_photography();

?>

<section class="block-tall_links<?php if(!$has_photography) echo ' block-tall_links--type'; ?>">
    <div class="<?= $has_photography ? 'container-fluid' : 'container'; ?>">
        <div class="row justify-content-center <?= $has_photography ? 'g-0' : 'g-3'; ?>">
            
            <?php while(have_rows('links')): the_row(); 
            
                $image = $has_photography ? wp_get_attachment_image(get_sub_field('image'), 'full') : '';
                $link = get_sub_field('link');
                $link_url = $link['url'];
                $link_title = $link['title'];
                $link_target = $link['target'] ? $link['target'] : '_self';

            ?>

                <div class="col-lg-4 col-md-6<?php if($has_photography) echo ' g-0'; ?>">
                    <a href="<?= $link_url ?>" class="d-flex tall-link<?php if(!$image) echo ' tall-link--plain'; ?>" target="<?= $link_target; ?>">
                        <?= $image; ?>
                        <?php if(!$image): ?>
                            <span class="tall-link__top">
                                <span class="tall-link__index"><?= canyon_index(get_row_index()); ?></span>
                                <span class="type-arrow" aria-hidden="true"></span>
                            </span>
                        <?php endif; ?>
                        <h2 class="mt-auto"><?= $link_title; ?></h2>
                    </a>
                </div>

            <?php endwhile; ?>

        </div>
    </div>
</section>