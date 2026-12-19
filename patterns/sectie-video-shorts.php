<?php
/**
 * Title: Shorts en video's met knop
 * Slug: stemlp-2025/sectie-video-shorts
 * Categories: stemlp
 * Keywords: video, shorts, youtube, overzicht
 * Description: De nieuwste shorts en video's met een knop naar het overzicht.
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"wide","className":"lp-section","layout":{"type":"default"}} -->
<section class="wp-block-group alignwide lp-section"><!-- wp:heading {"style":{"typography":{"textAlign":"center"}}} -->
<h2 class="wp-block-heading has-text-align-center">Shorts</h2>
<!-- /wp:heading -->

<!-- wp:lp/shorts {"count": 4} /-->

<!-- wp:heading {"style":{"typography":{"textAlign":"center"}}} -->
<h2 class="wp-block-heading has-text-align-center">Video's</h2>
<!-- /wp:heading -->

<!-- wp:lp/videos {"count": 3} /-->

<!-- wp:buttons {"layout": {"type": "flex", "justifyContent": "center"}} -->
<div class="wp-block-buttons"><!-- wp:button {"metadata": {"bindings": {"url": {"source": "lp-core/pagina", "args": {"key": "video-shorts"}}}}} -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/video-en-shorts/">Alle video's en shorts</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></section>
<!-- /wp:group -->
