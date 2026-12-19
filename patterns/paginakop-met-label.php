<?php
/**
 * Title: Paginakop met label
 * Slug: stemlp-2025/paginakop-met-label
 * Categories: stemlp
 * Keywords: paginakop, titel, label
 * Description: Donkerblauwe kop met de paginatitel (kies bij het blok een afbeelding als achtergrond), en daaronder een label boven de tekst.
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:cover {"dimRatio":100,"customOverlayColor":"#03254c","minHeight":347,"contentPosition":"bottom center","isDark":true,"align":"full","className":"lp-hero"} -->
<div class="wp-block-cover alignfull is-dark has-custom-content-position is-position-bottom-center lp-hero" style="min-height:347px"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim" style="background-color:#03254c"></span><div class="wp-block-cover__inner-container"><!-- wp:post-title {"textAlign":"center","level":1,"className":"lp-title-box"} /--></div></div>
<!-- /wp:cover -->

<!-- wp:group {"align":"wide","className":"lp-doc-wrap","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide lp-doc-wrap"><!-- wp:paragraph {"className":"is-style-lp-label"} -->
<p class="is-style-lp-label">Label</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Begin hier met de tekst van de pagina.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
