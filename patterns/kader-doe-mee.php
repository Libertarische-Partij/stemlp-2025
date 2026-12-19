<?php
/**
 * Title: Doe mee-kader
 * Slug: stemlp-2025/kader-doe-mee
 * Categories: stemlp
 * Keywords: doe mee, kader, callout, word lid, knoppen
 * Description: Kader met label, kop en twee knoppen. De knoppen halen hun link uit LP instellingen.
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"className": "is-style-lp-callout", "style": {"spacing": {"margin": {"top": "4rem"}}}, "layout": {"type": "default"}} -->
<div class="wp-block-group is-style-lp-callout" style="margin-top:4rem"><!-- wp:paragraph {"className":"lp-callout__label"} -->
<p class="lp-callout__label">Doe mee</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3,"className":"lp-callout__title"} -->
<h3 class="wp-block-heading lp-callout__title">Sta jij achter de Libertaire Partij?</h3>
<!-- /wp:heading -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"metadata": {"bindings": {"url": {"source": "lp-core/pagina", "args": {"key": "standpunten"}}}}} -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/verkiezingen/standpunten/">Alle standpunten</a></div>
<!-- /wp:button -->

<!-- wp:button {"className": "is-style-lp-orange", "metadata": {"bindings": {"url": {"source": "lp-core/pagina", "args": {"key": "lid"}}}}} -->
<div class="wp-block-button is-style-lp-orange"><a class="wp-block-button__link wp-element-button" href="/word-lid/">Word lid</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
