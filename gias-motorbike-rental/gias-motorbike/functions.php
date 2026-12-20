<?php
/**
 * Gia's Motorbike Rental theme functions.
 *
 * Contact details live here, in one place. Every WhatsApp / call link on the
 * site (header, page sections, footer and the floating button) uses them.
 */

// WhatsApp number: digits only, with country code, no "+" (used for wa.me links).
define( 'GIAS_WA_NUMBER', '639385554049' );
define( 'GIAS_WA_DISPLAY', '+63 938 555 4049' );

// Calls / SMS number.
define( 'GIAS_CALL_NUMBER', '+639982964296' );
define( 'GIAS_CALL_DISPLAY', '+63 998 296 4296' );

// Google Maps listing (replace with the "Share" link from the Google Maps listing).
define( 'GIAS_MAPS_URL', 'https://www.google.com/maps/search/?api=1&query=Gia%27s+Motorbike+Rental+Palawan' );

/**
 * Build a wa.me link, optionally with a pre-filled message.
 */
function gias_wa_link( $message = '' ) {
	$url = 'https://wa.me/' . GIAS_WA_NUMBER;
	if ( '' !== $message ) {
		$url .= '?text=' . rawurlencode( $message );
	}
	return $url;
}

/** Default "I want to book" message. */
function gias_booking_message( $bike = '' ) {
	$msg = "Hi Gia's Motorbike Rental! I'd like to rent " . ( $bike ? 'a ' . $bike : 'a scooter' ) . ".\n";
	$msg .= "Dates: \nPickup location: \nNumber of bikes: ";
	return $msg;
}

add_action( 'after_setup_theme', function () {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'style.css' );
} );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'gias-motorbike', get_stylesheet_uri(), array(), wp_get_theme()->get( 'Version' ) );
} );

add_action( 'init', function () {
	register_block_pattern_category( 'gias-motorbike', array( 'label' => __( "Gia's Motorbike Rental", 'gias-motorbike' ) ) );

	register_block_style( 'core/button', array( 'name' => 'whatsapp', 'label' => __( 'WhatsApp', 'gias-motorbike' ) ) );
	register_block_style( 'core/button', array( 'name' => 'light-outline', 'label' => __( 'Light outline', 'gias-motorbike' ) ) );
} );

/**
 * Floating WhatsApp button, shown on every page.
 */
add_action( 'wp_footer', function () {
	printf(
		'<a class="wa-float" href="%1$s" target="_blank" rel="noopener" aria-label="%2$s">%3$s<span class="wa-float__label">%4$s</span></a>',
		esc_url( gias_wa_link( gias_booking_message() ) ),
		esc_attr__( 'Chat with us on WhatsApp', 'gias-motorbike' ),
		gias_wa_icon(), // phpcs:ignore WordPress.Security.EscapeOutput -- static SVG.
		esc_html__( 'Book on WhatsApp', 'gias-motorbike' )
	);
} );

/** WhatsApp logo as inline SVG. */
function gias_wa_icon() {
	return '<svg class="wa-icon" viewBox="0 0 32 32" aria-hidden="true" focusable="false"><path fill="currentColor" d="M16.04 3C8.86 3 3.03 8.82 3.03 16c0 2.3.6 4.53 1.74 6.5L3 29l6.68-1.75A12.95 12.95 0 0 0 16.04 29C23.2 29 29.04 23.18 29.04 16S23.2 3 16.04 3Zm0 23.62c-2.02 0-3.99-.54-5.71-1.57l-.41-.24-3.96 1.04 1.06-3.86-.27-.4A10.56 10.56 0 0 1 5.4 16c0-5.86 4.77-10.62 10.64-10.62 5.86 0 10.63 4.76 10.63 10.62 0 5.86-4.77 10.62-10.63 10.62Zm5.83-7.95c-.32-.16-1.89-.93-2.18-1.04-.3-.1-.51-.16-.72.16-.21.32-.83 1.04-1.01 1.25-.19.21-.37.24-.69.08-.32-.16-1.35-.5-2.57-1.59-.95-.85-1.59-1.9-1.78-2.22-.19-.32-.02-.49.14-.65.14-.14.32-.37.48-.56.16-.19.21-.32.32-.53.1-.21.05-.4-.03-.56-.08-.16-.72-1.73-.98-2.37-.26-.62-.52-.54-.72-.55h-.61c-.21 0-.56.08-.85.4-.29.32-1.12 1.09-1.12 2.66s1.14 3.08 1.3 3.3c.16.21 2.25 3.43 5.45 4.81.76.33 1.35.52 1.81.67.76.24 1.46.21 2 .13.61-.09 1.89-.77 2.15-1.52.27-.75.27-1.39.19-1.52-.08-.13-.29-.21-.61-.37Z"/></svg>';
}
