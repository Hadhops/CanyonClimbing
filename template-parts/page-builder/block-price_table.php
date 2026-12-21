<?php
/**
 * Price Table block.
 *
 * A label column plus up to four value columns. A column whose heading is
 * empty is left out, so the same block suits two, three or four columns.
 */

$intro         = get_sub_field( 'intro' );
$label_heading = trim( (string) get_sub_field( 'label_heading' ) );
$note          = get_sub_field( 'note' );

$columns = array();
for ( $i = 1; $i <= 4; $i++ ) {
    $heading = trim( (string) get_sub_field( 'heading_' . $i ) );
    if ( $heading !== '' ) {
        $columns[ $i ] = $heading;
    }
}

$rows = array();
if ( have_rows( 'rows' ) ) {
    while ( have_rows( 'rows' ) ) {
        the_row();
        $label = trim( (string) get_sub_field( 'label' ) );
        if ( $label === '' ) {
            continue;
        }
        $values = array();
        foreach ( array_keys( $columns ) as $i ) {
            $values[ $i ] = trim( (string) get_sub_field( 'value_' . $i ) );
        }
        $rows[] = array( 'label' => $label, 'values' => $values );
    }
}

if ( ! $rows ) {
    return;
}

$count = count( $columns );
?>

<section class="block-price-table">
    <div class="container">
        <div class="row justify-content-center">

            <?php if ( $intro ) : ?>
            <div class="col-xxl-9 col-md-10 mb-5 content-style">
                <?= $intro; ?>
            </div>
            <?php endif; ?>

            <div class="col-xxl-9 col-md-10">
                <table class="price-table price-table--cols-<?= (int) $count; ?>">
                    <thead>
                        <tr>
                            <th scope="col" class="price-table__label"><?= esc_html( $label_heading ); ?></th>
                            <?php foreach ( $columns as $heading ) : ?>
                            <th scope="col" class="price-table__value"><?= esc_html( $heading ); ?></th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ( $rows as $row ) : ?>
                        <tr>
                            <th scope="row" class="price-table__label"><?= str_replace( '/', '/<wbr>', esc_html( $row['label'] ) ); ?></th>
                            <?php foreach ( $row['values'] as $value ) : ?>
                            <td class="price-table__value"><?= esc_html( $value ); ?></td>
                            <?php endforeach; ?>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <?php if ( $note ) : ?>
                <p class="price-table__note"><?= wp_kses( $note, array( 'br' => array() ) ); ?></p>
                <?php endif; ?>
            </div>

        </div>
    </div>
</section>
