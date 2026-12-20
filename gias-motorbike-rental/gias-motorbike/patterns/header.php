<?php
/**
 * Title: Header
 * Slug: gias-motorbike/header
 * Categories: header
 * Block Types: core/template-part/header
 * Inserter: no
 */
?>
<!-- wp:group {"className":"site-header__inner","layout":{"type":"constrained"}} -->
<div class="wp-block-group site-header__inner"><!-- wp:group {"align":"wide","className":"site-header__bar","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide site-header__bar"><!-- wp:group {"className":"brand","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group brand"><!-- wp:paragraph {"className":"brand__mark"} -->
<p class="brand__mark">G</p>
<!-- /wp:paragraph -->

<!-- wp:site-title {"level":0,"className":"brand__name"} /--></div>
<!-- /wp:group -->

<!-- wp:navigation {"overlayMenu":"mobile","className":"site-nav","layout":{"type":"flex","justifyContent":"right"}} -->
<!-- wp:navigation-link {"label":"Scooters","url":"/#bikes","kind":"custom","isTopLevelLink":true} /-->
<!-- wp:navigation-link {"label":"How it works","url":"/#how","kind":"custom","isTopLevelLink":true} /-->
<!-- wp:navigation-link {"label":"FAQ","url":"/#faq","kind":"custom","isTopLevelLink":true} /-->
<!-- wp:navigation-link {"label":"Contact","url":"/#contact","kind":"custom","isTopLevelLink":true} /-->
<!-- /wp:navigation -->

<!-- wp:buttons {"className":"header-cta"} -->
<div class="wp-block-buttons header-cta"><!-- wp:button {"className":"is-style-whatsapp"} -->
<div class="wp-block-button is-style-whatsapp"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( gias_wa_link( gias_booking_message() ) ); ?>" target="_blank" rel="noreferrer noopener">WhatsApp us</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
