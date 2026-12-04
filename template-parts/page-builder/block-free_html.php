<?php 
//content
$content = get_sub_field('html_text');

?>

<section class="block-html section--html-block">
    <div class="container">
        <div class="row justify-content-center align-items-center">
            <?php // The column takes the row's gutter padding and full width.
            // Without it each top-level element of the pasted code becomes a
            // row child itself, and fixed-size embeds (such as the CRM's 35px
            // cart iframe) lose 30px of their width to that padding. ?>
            <div class="col-12">
                <?= $content; ?>
            </div>
        </div>
    </div>
</section>