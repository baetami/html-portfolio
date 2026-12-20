<?php
/**
 * Title: Footer
 * Slug: gias-motorbike/footer
 * Categories: footer
 * Block Types: core/template-part/footer
 * Inserter: no
 */
?>
<!-- wp:group {"className":"site-footer__inner","layout":{"type":"constrained"}} -->
<div class="wp-block-group site-footer__inner"><!-- wp:columns {"align":"wide"} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"40%"} -->
<div class="wp-block-column" style="flex-basis:40%"><!-- wp:paragraph {"className":"footer-brand"} -->
<p class="footer-brand">Gia's Motorbike Rental</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Scooter and motorbike rental in Palawan, Philippines. Open 24 hours, book online any time on WhatsApp.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Contact</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>WhatsApp: <a href="<?php echo esc_url( gias_wa_link() ); ?>"><?php echo esc_html( GIAS_WA_DISPLAY ); ?></a><br>Calls / SMS: <a href="tel:<?php echo esc_attr( GIAS_CALL_NUMBER ); ?>"><?php echo esc_html( GIAS_CALL_DISPLAY ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Hours</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Open 24 hours, 7 days a week<br><a href="<?php echo esc_url( GIAS_MAPS_URL ); ?>" target="_blank" rel="noreferrer noopener">Find us on Google Maps</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:group {"align":"wide","className":"footer-legal","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide footer-legal"><!-- wp:paragraph -->
<p>© <?php echo esc_html( gmdate( 'Y' ) ); ?> Gia's Motorbike Rental · Palawan, Philippines</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
