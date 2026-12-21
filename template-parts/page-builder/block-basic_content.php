<?php 
//content
$content = get_sub_field('content');
$link = get_sub_field('link');


//settings
$is_wide = get_sub_field('is_wide');

//styling classes
$class = get_sub_field('block_class');
$row_id = get_sub_field('row_id');
$section_class = 'block-basic';
if(!$is_wide) $section_class .= ' block-basic--narrow';

// Wide fills the content width, like most other blocks; Narrow matches
// the Accordion and Price Table column
$col_class = $is_wide ? 'col-12' : 'col-12 col-xxl-9 block-basic__col--inset';

?>

<section class="<?= $section_class . ' ' . $class; ?>"<?php if($row_id) echo ' id="' . esc_attr($row_id) . '"'; ?>>
    <div class="container">
        <div class="row justify-content-left align-items-center">
            <div class="<?= $col_class; ?>">
                <div class="content-style ">
                    <?= $content; ?>
                </div>
                <?php if($link): ?>
                <a class="btn mt-5" href="<?= $link['url']; ?>"
                    target="<?= $link['target'] ? $link['target'] : '_self'; ?>"><?= $link['title']; ?></a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>