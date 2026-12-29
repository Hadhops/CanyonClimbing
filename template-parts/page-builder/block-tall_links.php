<?php 

// Full-width photos when every link has an image. Otherwise square cards, where
// a link with an image shows it and one without gets a colour card.
$links = get_sub_field('links');
$link_images = array();
if(is_array($links)):
    foreach($links as $row) $link_images[] = canyon_media_html($row['image'] ?? 0);
endif;
$is_cards = in_array('', $link_images, true);

?>

<section class="block-tall_links<?php if($is_cards) echo ' block-tall_links--type'; ?>">
    <div class="<?= $is_cards ? 'container' : 'container-fluid'; ?>">
        <div class="row justify-content-center <?= $is_cards ? 'g-3' : 'g-0'; ?>">
            
            <?php while(have_rows('links')): the_row(); 
            
                $image = $link_images[get_row_index() - 1];
                $text = trim((string) get_sub_field('text'));
                $link = get_sub_field('link');
                $link_url = $link['url'];
                $link_title = $link['title'];
                $link_target = $link['target'] ? $link['target'] : '_self';

            ?>

                <div class="col-lg-4 col-md-6<?php if(!$is_cards) echo ' g-0'; ?>">
                    <a href="<?= $link_url ?>" class="d-flex tall-link<?php if(!$image) echo ' tall-link--plain'; if($text) echo ' tall-link--has-text'; ?>" target="<?= $link_target; ?>">
                        <?= $image; ?>
                        <?php if(!$image): ?>
                            <span class="tall-link__top">
                                <span class="tall-link__index"><?= canyon_index(get_row_index()); ?></span>
                                <span class="type-arrow" aria-hidden="true"></span>
                            </span>
                        <?php endif; ?>
                        <div class="tall-link__body mt-auto">
                            <h2><?= $link_title; ?></h2>
                            <?php if($text): ?>
                                <div class="tall-link__text"><p><?= esc_html($text); ?></p></div>
                            <?php endif; ?>
                        </div>
                    </a>
                </div>

            <?php endwhile; ?>

        </div>
    </div>
</section>