<?php 

// white is the default the scroll script assumes for the first block
$colour = match( get_sub_field('new_background_colour') ) {
    'Pale Yellow' => '#F7E6BB',
    'Yellow'      => '#F2BD24',
    'Black'       => '#29282B',
    default       => '#FFFFFF',
};

?>

<div class="block-bg-colour" data-new-colour="<?= $colour; ?>"></div>