<?php
/**
 * Photos and the image-free design.
 *
 * Every image field is optional. A header, block or tile with an image (or
 * video) shows it; one without uses the type-and-colour design instead.
 * Each template decides for itself, so the two can be mixed on a page.
 *
 * @package Canyon
 */

/**
 * Markup for a background image, or the video that replaces it.
 *
 * Empty when there is neither, or when the image has been deleted from the
 * Media Library, which tells the template to use the image-free design.
 *
 * @param int    $image_id  Attachment ID.
 * @param string $video_url Video file URL.
 * @param array  $attr      Extra attributes for the image.
 * @return string
 */
function canyon_media_html( $image_id, $video_url = '', $attr = array() ) {
	if ( $video_url ) {
		$poster = $image_id ? wp_get_attachment_url( $image_id ) : '';

		return '<video preload="none" playsinline autoplay muted loop'
			. ( $poster ? ' poster="' . esc_url( $poster ) . '"' : '' ) . '>'
			. '<source src="' . esc_url( $video_url ) . '" type="video/mp4"></video>';
	}

	return $image_id ? wp_get_attachment_image( $image_id, 'full', false, $attr ) : '';
}

/**
 * Two-digit index for the typographic design ("01", "02" ...).
 *
 * @param int $n Position, starting at 1.
 * @return string
 */
function canyon_index( $n ) {
	return str_pad( (string) (int) $n, 2, '0', STR_PAD_LEFT );
}

/**
 * Next number in a named sequence for this page view, so repeated blocks
 * of one type are numbered 01, 02, 03 down the page.
 *
 * @param string $sequence Sequence name.
 * @return int
 */
function canyon_next_index( $sequence ) {
	static $counters = array();
	$counters[ $sequence ] = isset( $counters[ $sequence ] ) ? $counters[ $sequence ] + 1 : 1;
	return $counters[ $sequence ];
}
