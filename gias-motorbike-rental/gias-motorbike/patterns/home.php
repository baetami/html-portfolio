<?php
/**
 * Title: Home page
 * Slug: gias-motorbike/home
 * Categories: gias-motorbike
 * Inserter: no
 *
 * Everything in [square brackets] is draft placeholder text to confirm or replace.
 */

$img  = get_theme_file_uri( 'assets/images/' );
$book = esc_url( gias_wa_link( gias_booking_message() ) );

$bikes = array(
	array(
		'name'  => 'Honda Click 125',
		'img'   => 'scooter-white.svg',
		'tag'   => 'Most popular',
		'desc'  => 'Comfortable automatic scooter with room for two and storage under the seat. Great for island road trips.',
		'specs' => array( 'Automatic', '125cc', '2 riders' ),
		'price' => '[₱000]',
	),
	array(
		'name'  => 'Honda BeAT',
		'img'   => 'scooter-yellow.svg',
		'tag'   => 'Easy to ride',
		'desc'  => 'Light, nimble and very fuel-efficient. Perfect for getting around town and first-time riders.',
		'specs' => array( 'Automatic', '110cc', 'Fuel saver' ),
		'price' => '[₱000]',
	),
	array(
		'name'  => 'Need something else?',
		'img'   => 'scooter-red.svg',
		'tag'   => 'Groups and long stays',
		'desc'  => 'Several bikes for a group, or a weekly or monthly rental? Message us and we will check availability.',
		'specs' => array( 'Weekly rates', 'Monthly rates', 'Groups' ),
		'price' => '',
	),
);

$faqs = array(
	'What do I need to rent a scooter?' => '[Confirm: a valid driver\'s license, a passport or valid ID, and a security deposit.] Send us a photo of your ID on WhatsApp to speed things up.',
	'How do I book?'                    => 'Send us a WhatsApp message with your dates, your pickup location and how many bikes you need. We reply quickly, day or night, and confirm your booking right in the chat.',
	'Can you deliver the scooter to my hotel?' => '[Confirm: yes, we can deliver and collect from your hotel or the airport. A small fee may apply depending on location.]',
	'Are helmets included?'             => '[Confirm: yes, every rental comes with a helmet, and a second helmet for your passenger on request.]',
	'What about fuel?'                  => '[Confirm: the scooter comes with fuel to get you to the nearest station. Please return it with the same level.]',
	'Can I pick up or return at night?' => 'Yes. We are open 24 hours, so early flights and late arrivals are no problem. Just tell us your time on WhatsApp.',
);
?>
<!-- wp:group {"align":"full","className":"section hero","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull section hero"><!-- wp:columns {"verticalAlignment":"center","align":"wide","className":"hero__cols"} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center hero__cols"><!-- wp:column {"verticalAlignment":"center","width":"56%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:56%"><!-- wp:paragraph {"className":"rating-chip"} -->
<p class="rating-chip"><span class="stars" aria-hidden="true">★★★★★</span> <strong>5.0</strong> on Google · 58 reviews</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">Explore Palawan on two wheels.</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"hero__lead"} -->
<p class="hero__lead">Clean, well-kept scooters for rent. Book in a minute on WhatsApp, any time of day or night.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"hero__buttons"} -->
<div class="wp-block-buttons hero__buttons"><!-- wp:button {"className":"is-style-whatsapp"} -->
<div class="wp-block-button is-style-whatsapp"><a class="wp-block-button__link wp-element-button" href="<?php echo $book; ?>" target="_blank" rel="noreferrer noopener">Book on WhatsApp</a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-light-outline"} -->
<div class="wp-block-button is-style-light-outline"><a class="wp-block-button__link wp-element-button" href="#bikes">See our scooters</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:paragraph {"className":"hero__note"} -->
<p class="hero__note">Open 24 hours · Online booking 24/7 · WhatsApp <?php echo esc_html( GIAS_WA_DISPLAY ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:image {"className":"hero__art"} -->
<figure class="wp-block-image hero__art"><img src="<?php echo esc_url( $img . 'scooter-red.svg' ); ?>" alt="Red automatic scooter"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"trust","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull trust"><!-- wp:columns {"align":"wide","className":"trust__row"} -->
<div class="wp-block-columns alignwide trust__row"><?php
$trust = array(
	array( '5.0 ★', 'Google rating from 58 riders' ),
	array( '24/7', 'Open 24 hours, every day' ),
	array( '1 min', 'To book on WhatsApp' ),
	array( 'Palawan', 'Local, friendly service' ),
);
foreach ( $trust as $t ) :
	?><!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"trust__big"} -->
<p class="trust__big"><?php echo esc_html( $t[0] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"trust__small"} -->
<p class="trust__small"><?php echo esc_html( $t[1] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --><?php endforeach; ?></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"anchor":"bikes","align":"full","className":"section bikes","layout":{"type":"constrained"}} -->
<div id="bikes" class="wp-block-group alignfull section bikes"><!-- wp:paragraph {"className":"eyebrow"} -->
<p class="eyebrow">Our scooters</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Pick your ride</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"section__lead"} -->
<p class="section__lead">All our scooters are automatic: no gears, easy to ride. Tap a bike to ask about it on WhatsApp.</p>
<!-- /wp:paragraph -->

<!-- wp:columns {"align":"wide","className":"bike-grid"} -->
<div class="wp-block-columns alignwide bike-grid"><?php foreach ( $bikes as $b ) : ?><!-- wp:column {"className":"bike-card"} -->
<div class="wp-block-column bike-card"><!-- wp:image {"className":"bike-card__img"} -->
<figure class="wp-block-image bike-card__img"><img src="<?php echo esc_url( $img . $b['img'] ); ?>" alt="<?php echo esc_attr( $b['name'] ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"bike-card__tag"} -->
<p class="bike-card__tag"><?php echo esc_html( $b['tag'] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html( $b['name'] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html( $b['desc'] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"specs"} -->
<ul class="wp-block-list specs"><?php foreach ( $b['specs'] as $s ) : ?><!-- wp:list-item -->
<li><?php echo esc_html( $s ); ?></li>
<!-- /wp:list-item --><?php endforeach; ?></ul>
<!-- /wp:list -->

<!-- wp:paragraph {"className":"price"} -->
<p class="price"><?php echo $b['price'] ? 'From <strong>' . esc_html( $b['price'] ) . '</strong> / day' : 'Ask us for a quote'; ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"width":100,"className":"is-style-whatsapp"} -->
<div class="wp-block-button has-custom-width wp-block-button__width-100 is-style-whatsapp"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( gias_wa_link( gias_booking_message( $b['price'] ? $b['name'] : '' ) ) ); ?>" target="_blank" rel="noreferrer noopener"><?php echo $b['price'] ? 'Ask about this bike' : 'Message us'; ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --><?php endforeach; ?></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"anchor":"how","align":"full","className":"section how","layout":{"type":"constrained"}} -->
<div id="how" class="wp-block-group alignfull section how"><!-- wp:paragraph {"className":"eyebrow"} -->
<p class="eyebrow">How it works</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Booked in three messages</h2>
<!-- /wp:heading -->

<!-- wp:columns {"align":"wide","className":"steps"} -->
<div class="wp-block-columns alignwide steps"><?php
$steps = array(
	array( 'Message us on WhatsApp', 'Tell us your dates, where you are staying and how many scooters you need.' ),
	array( 'Confirm your booking', 'We confirm the bike and the price, and you send a photo of your ID and license.' ),
	array( 'Pick up and ride', 'Collect your scooter (helmet included) and go explore Palawan.' ),
);
foreach ( $steps as $i => $s ) :
	?><!-- wp:column {"className":"step"} -->
<div class="wp-block-column step"><!-- wp:paragraph {"className":"step__num"} -->
<p class="step__num"><?php echo (int) $i + 1; ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><?php echo esc_html( $s[0] ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php echo esc_html( $s[1] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --><?php endforeach; ?></div>
<!-- /wp:columns -->

<!-- wp:buttons {"className":"center-buttons","layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons center-buttons"><!-- wp:button {"className":"is-style-whatsapp"} -->
<div class="wp-block-button is-style-whatsapp"><a class="wp-block-button__link wp-element-button" href="<?php echo $book; ?>" target="_blank" rel="noreferrer noopener">Start your booking</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"anchor":"reviews","align":"full","className":"section reviews","layout":{"type":"constrained"}} -->
<div id="reviews" class="wp-block-group alignfull section reviews"><!-- wp:paragraph {"className":"eyebrow"} -->
<p class="eyebrow">Reviews</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Rated 5.0 by 58 riders on Google</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"big-stars"} -->
<p class="big-stars" aria-label="5 out of 5 stars">★★★★★</p>
<!-- /wp:paragraph -->

<!-- wp:columns {"align":"wide","className":"review-grid"} -->
<div class="wp-block-columns alignwide review-grid"><?php for ( $r = 1; $r <= 3; $r++ ) : ?><!-- wp:column {"className":"review-card"} -->
<div class="wp-block-column review-card"><!-- wp:paragraph {"className":"review-card__stars"} -->
<p class="review-card__stars">★★★★★</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"review-card__text"} -->
<p class="review-card__text">[Paste a real Google review here, with the reviewer's permission.]</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"review-card__name"} -->
<p class="review-card__name">[Reviewer name] · Google</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --><?php endfor; ?></div>
<!-- /wp:columns -->

<!-- wp:buttons {"className":"center-buttons","layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons center-buttons"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( GIAS_MAPS_URL ); ?>" target="_blank" rel="noreferrer noopener">Read all reviews on Google</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"anchor":"faq","align":"full","className":"section faq","layout":{"type":"constrained"}} -->
<div id="faq" class="wp-block-group alignfull section faq"><!-- wp:paragraph {"className":"eyebrow"} -->
<p class="eyebrow">Good to know</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Frequently asked questions</h2>
<!-- /wp:heading -->
<?php foreach ( $faqs as $q => $a ) : ?>
<!-- wp:details {"className":"faq__item"} -->
<details class="wp-block-details faq__item"><summary><?php echo esc_html( $q ); ?></summary><!-- wp:paragraph -->
<p><?php echo esc_html( $a ); ?></p>
<!-- /wp:paragraph --></details>
<!-- /wp:details -->
<?php endforeach; ?></div>
<!-- /wp:group -->

<!-- wp:group {"anchor":"contact","align":"full","className":"section contact","layout":{"type":"constrained"}} -->
<div id="contact" class="wp-block-group alignfull section contact"><!-- wp:heading -->
<h2 class="wp-block-heading">Ready to ride?</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"section__lead"} -->
<p class="section__lead">WhatsApp is the fastest way to reach us. We are open 24 hours and answer bookings day and night.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className":"center-buttons contact__buttons","layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons center-buttons contact__buttons"><!-- wp:button {"className":"is-style-whatsapp is-big"} -->
<div class="wp-block-button is-style-whatsapp is-big"><a class="wp-block-button__link wp-element-button" href="<?php echo $book; ?>" target="_blank" rel="noreferrer noopener">WhatsApp <?php echo esc_html( GIAS_WA_DISPLAY ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:columns {"className":"contact__alt"} -->
<div class="wp-block-columns contact__alt"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph -->
<p><strong>Calls / SMS</strong><br><a href="tel:<?php echo esc_attr( GIAS_CALL_NUMBER ); ?>"><?php echo esc_html( GIAS_CALL_DISPLAY ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph -->
<p><strong>Hours</strong><br>Open 24 hours, 7 days</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph -->
<p><strong>Location</strong><br><a href="<?php echo esc_url( GIAS_MAPS_URL ); ?>" target="_blank" rel="noreferrer noopener">Open in Google Maps</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
