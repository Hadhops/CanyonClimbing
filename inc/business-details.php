<?php
/**
 * Business details: opening hours, address, phone and email.
 *
 * Entered once in Site Information > Business Details and shown everywhere
 * from there: the main menu and footer print them directly, page content uses
 * the shortcodes below, and wp_head outputs them as schema.org structured data.
 *
 * @package Canyon
 */

/**
 * Day keys in week order, with their short and long names.
 */
function canyon_business_days() {
	return array(
		'mon' => array( 'Mon', 'Monday' ),
		'tue' => array( 'Tue', 'Tuesday' ),
		'wed' => array( 'Wed', 'Wednesday' ),
		'thu' => array( 'Thu', 'Thursday' ),
		'fri' => array( 'Fri', 'Friday' ),
		'sat' => array( 'Sat', 'Saturday' ),
		'sun' => array( 'Sun', 'Sunday' ),
	);
}

/**
 * Format a 24-hour "H:i" time as "6:30am" or "10pm".
 */
function canyon_format_time( $time ) {
	$ts = strtotime( '1970-01-01 ' . $time );
	if ( false === $ts ) {
		return '';
	}
	return date( 'i', $ts ) === '00' ? date( 'ga', $ts ) : date( 'g:ia', $ts );
}

/**
 * Label a set of day keys, e.g. "Mon-Fri" / "Monday to Friday" for a run of
 * consecutive days, or "Mon, Wed" / "Monday and Wednesday" otherwise.
 */
function canyon_format_days( $keys, $long = false ) {
	$days  = canyon_business_days();
	$order = array_keys( $days );
	$keys  = array_values( array_intersect( $order, (array) $keys ) );
	if ( ! $keys ) {
		return '';
	}
	$i     = $long ? 1 : 0;
	$names = array_map( function ( $k ) use ( $days, $i ) { return $days[ $k ][ $i ]; }, $keys );

	$first       = array_search( $keys[0], $order, true );
	$consecutive = count( $keys ) > 1 && array_slice( $order, $first, count( $keys ) ) === $keys;

	if ( 1 === count( $names ) ) {
		return $names[0];
	}
	if ( $consecutive && count( $names ) > 2 ) {
		return $long ? $names[0] . ' to ' . end( $names ) : $names[0] . '-' . end( $names );
	}
	if ( $long ) {
		$last = array_pop( $names );
		return implode( ', ', $names ) . ' and ' . $last;
	}
	return $consecutive ? $names[0] . '-' . end( $names ) : implode( ', ', $names );
}

/**
 * The opening hours as display-ready rows.
 *
 * @return array[] Each row: days, days_long, hours, hours_long, day_keys, opens, closes.
 */
function canyon_opening_hours() {
	$rows = get_field( 'opening_hours', 'option' );
	$out  = array();
	if ( ! is_array( $rows ) ) {
		return $out;
	}
	foreach ( $rows as $row ) {
		if ( empty( $row['days'] ) || empty( $row['opens'] ) || empty( $row['closes'] ) ) {
			continue;
		}
		$opens  = canyon_format_time( $row['opens'] );
		$closes = canyon_format_time( $row['closes'] );
		$out[]  = array(
			'day_keys'   => (array) $row['days'],
			'opens'      => $row['opens'],
			'closes'     => $row['closes'],
			'days'       => canyon_format_days( $row['days'] ),
			'days_long'  => canyon_format_days( $row['days'], true ),
			'hours'      => $opens . '-' . $closes,
			'hours_long' => $opens . ' to ' . $closes,
		);
	}
	return $out;
}

/**
 * The opening hours as HTML.
 *
 * @param array $args {
 *     @type string $style  "short" (Mon-Fri 6:30am-10pm) or "long" (Monday to Friday, 6:30am to 10pm).
 *     @type string $lines  "br" for one paragraph with line breaks, "p" for a paragraph per row.
 *     @type bool   $note   Whether to add the Opening Hours Note.
 *     @type string $class  Extra classes for each paragraph.
 *     @type string $label  Optional bold label above the hours, inside the first paragraph.
 * }
 */
function canyon_opening_hours_html( $args = array() ) {
	$args = wp_parse_args( $args, array(
		'style' => 'short',
		'lines' => 'br',
		'note'  => true,
		'class' => '',
		'label' => '',
	) );
	$rows = canyon_opening_hours();
	if ( ! $rows ) {
		return '';
	}
	$long  = 'long' === $args['style'];
	$class = trim( 'opening-hours ' . $args['class'] );
	$lines = array();
	foreach ( $rows as $row ) {
		$lines[] = esc_html( $long ? $row['days_long'] . ', ' . $row['hours_long'] : $row['days'] . ' ' . $row['hours'] );
	}

	$label = $args['label'] ? '<strong>' . esc_html( $args['label'] ) . '</strong><br>' : '';
	if ( 'p' === $args['lines'] ) {
		$html = '';
		foreach ( $lines as $n => $line ) {
			$html .= '<p class="' . esc_attr( $class ) . '">' . ( 0 === $n ? $label : '' ) . $line . '</p>';
		}
	} else {
		$html = '<p class="' . esc_attr( $class ) . '">' . $label . implode( '<br>', $lines ) . '</p>';
	}

	$note = get_field( 'opening_hours_note', 'option' );
	if ( $args['note'] && $note ) {
		$html .= '<p class="' . esc_attr( trim( 'opening-hours__note ' . $args['class'] ) ) . '">' . esc_html( $note ) . '</p>';
	}
	return $html;
}

/**
 * The street address on one line, e.g. "9 – 13 Tinning St Brunswick 3056".
 */
function canyon_business_address() {
	$parts = array(
		get_field( 'business_street', 'option' ),
		get_field( 'business_suburb', 'option' ),
		get_field( 'business_postcode', 'option' ),
	);
	return trim( implode( ' ', array_filter( $parts ) ) );
}

/*
 * Shortcodes for use in any wysiwyg field. ACF and the_content both run
 * shortcodes, so these work in page builder blocks and Site Information.
 *
 * [opening_hours]                    Mon-Fri 6:30am-10pm, one paragraph, with the note
 * [opening_hours style="long"]       Monday to Friday, 6:30am to 10pm
 * [opening_hours lines="p" class="large-body" note="no"]
 */
add_shortcode( 'opening_hours', function ( $atts ) {
	$atts = shortcode_atts( array(
		'style' => 'short',
		'lines' => 'br',
		'note'  => 'yes',
		'class' => '',
		'label' => '',
	), $atts, 'opening_hours' );
	$atts['note']  = ! in_array( strtolower( $atts['note'] ), array( 'no', 'false', '0' ), true );
	$atts['class'] = implode( ' ', array_map( 'sanitize_html_class', preg_split( '/\s+/', $atts['class'], -1, PREG_SPLIT_NO_EMPTY ) ) );
	return canyon_opening_hours_html( $atts );
} );

add_shortcode( 'business_address', function () {
	return esc_html( canyon_business_address() );
} );

add_shortcode( 'business_phone', function () {
	$phone = get_field( 'business_phone', 'option' );
	if ( ! $phone ) {
		return '';
	}
	$tel = preg_replace( '/[^0-9+]/', '', $phone );
	return '<a href="tel:' . esc_attr( $tel ) . '">' . esc_html( $phone ) . '</a>';
} );

add_shortcode( 'business_email', function () {
	$email = get_field( 'business_email', 'option' );
	if ( ! $email || ! is_email( $email ) ) {
		return '';
	}
	return '<a href="mailto:' . esc_attr( antispambot( $email ) ) . '">' . esc_html( antispambot( $email ) ) . '</a>';
} );

/**
 * schema.org structured data, so search engines read the same hours and
 * address that the site shows.
 */
add_action( 'wp_head', function () {
	$days = canyon_business_days();
	$spec = array();
	foreach ( canyon_opening_hours() as $row ) {
		$spec[] = array(
			'@type'     => 'OpeningHoursSpecification',
			'dayOfWeek' => array_map( function ( $k ) use ( $days ) { return $days[ $k ][1]; }, array_values( array_intersect( array_keys( $days ), $row['day_keys'] ) ) ),
			'opens'     => $row['opens'],
			'closes'    => $row['closes'],
		);
	}

	$data = array(
		'@context' => 'https://schema.org',
		'@type'    => 'ExerciseGym',
		'@id'      => home_url( '/#business' ),
		'name'     => get_bloginfo( 'name' ),
		'url'      => home_url( '/' ),
		'logo'     => get_stylesheet_directory_uri() . '/static/logos/Canyon_Logo_Colour.svg',
	);
	if ( $phone = get_field( 'business_phone', 'option' ) ) {
		$data['telephone'] = $phone;
	}
	if ( $email = get_field( 'business_email', 'option' ) ) {
		$data['email'] = $email;
	}
	$street = get_field( 'business_street', 'option' );
	if ( $street ) {
		$data['address'] = array_filter( array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => $street,
			'addressLocality' => get_field( 'business_suburb', 'option' ),
			'addressRegion'   => get_field( 'business_state', 'option' ),
			'postalCode'      => get_field( 'business_postcode', 'option' ),
			'addressCountry'  => 'AU',
		) );
	}
	if ( $spec ) {
		$data['openingHoursSpecification'] = $spec;
	}
	$same_as = array();
	foreach ( array( 'facebook_link', 'instagram_link' ) as $social ) {
		$link = get_field( $social, 'option' );
		if ( ! empty( $link['url'] ) && '#' !== $link['url'] ) {
			$same_as[] = $link['url'];
		}
	}
	if ( $same_as ) {
		$data['sameAs'] = $same_as;
	}

	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
} );
