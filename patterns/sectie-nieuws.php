<?php
/**
 * Title: Nieuws met knop
 * Slug: stemlp-2025/sectie-nieuws
 * Categories: stemlp
 * Keywords: nieuws, berichten, overzicht
 * Description: Kop, de drie nieuwste berichten als kaarten en een knop naar het nieuws.
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"wide","className":"lp-section","layout":{"type":"default"}} -->
<section class="wp-block-group alignwide lp-section"><!-- wp:heading {"style":{"typography":{"textAlign":"center"}}} -->
<h2 class="wp-block-heading has-text-align-center">Nieuws</h2>
<!-- /wp:heading -->

<!-- wp:template-part {"slug":"nieuws-inleiding"} /-->

<!-- wp:query {"queryId":11,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"className":"lp-news"} -->
<div class="wp-block-query lp-news"><!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} -->
<!-- wp:group {"tagName":"article","className":"lp-news-card","layout":{"type":"default"}} -->
<article class="wp-block-group lp-news-card"><!-- wp:group {"className":"lp-news-card__media","layout":{"type":"default"}} -->
<div class="wp-block-group lp-news-card__media"><!-- wp:post-featured-image {"isLink":true,"height":"300px"} /-->

<!-- wp:group {"className":"lp-date-badge","layout":{"type":"default"}} -->
<div class="wp-block-group lp-date-badge"><!-- wp:post-date {"format":"j","metadata":{"bindings":{"datetime":{"source":"core/post-data","args":{"field":"date"}}}},"className":"lp-date-badge__day"} /-->

<!-- wp:post-date {"format":"M","metadata":{"bindings":{"datetime":{"source":"core/post-data","args":{"field":"date"}}}},"className":"lp-date-badge__month"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"lp-news-card__body","layout":{"type":"default"}} -->
<div class="wp-block-group lp-news-card__body"><!-- wp:post-date {"format":"D j F Y","metadata":{"bindings":{"datetime":{"source":"core/post-data","args":{"field":"date"}}}},"className":"lp-news-card__meta"} /-->

<!-- wp:post-title {"level":3,"isLink":true,"className":"lp-news-card__title"} /-->

<!-- wp:post-excerpt {"excerptLength":18,"className":"lp-news-card__excerpt"} /--></div>
<!-- /wp:group --></article>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query -->

<!-- wp:buttons {"layout": {"type": "flex", "justifyContent": "center"}} -->
<div class="wp-block-buttons"><!-- wp:button {"metadata": {"bindings": {"url": {"source": "lp-core/pagina", "args": {"key": "nieuws"}}}}} -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/nieuws/">Meer nieuws</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></section>
<!-- /wp:group -->
