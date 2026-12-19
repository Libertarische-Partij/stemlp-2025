<?php
/**
 * Title: Hero met knoppen
 * Slug: stemlp-2025/hero-met-knoppen
 * Categories: stemlp
 * Keywords: hero, cover, kop, knoppen
 * Description: Grote afbeelding met titel, ondertitel en twee knoppen.
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:cover {"dimRatio":100,"customOverlayColor":"#03254c","minHeight":460,"contentPosition":"bottom center","isDark":true,"align":"full","className":"lp-hero"} -->
<div class="wp-block-cover alignfull is-dark has-custom-content-position is-position-bottom-center lp-hero" style="min-height:460px"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim" style="background-color:#03254c"></span><div class="wp-block-cover__inner-container"><!-- wp:heading {"textAlign":"center","level":1,"className":"lp-title-box"} -->
<h1 class="wp-block-heading has-text-align-center lp-title-box">Titel van de pagina</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"lp-hero__sub"} -->
<p class="lp-hero__sub">Eén zin die zegt waar deze pagina over gaat.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"className": "lp-hero__cta"} -->
<div class="wp-block-buttons lp-hero__cta"><!-- wp:button {"className": "is-style-lp-orange", "metadata": {"bindings": {"url": {"source": "lp-core/pagina", "args": {"key": "lid"}}}}} -->
<div class="wp-block-button is-style-lp-orange"><a class="wp-block-button__link wp-element-button" href="/word-lid/">Word lid</a></div>
<!-- /wp:button -->

<!-- wp:button {"metadata": {"bindings": {"url": {"source": "lp-core/pagina", "args": {"key": "standpunten"}}}}} -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/verkiezingen/standpunten/">Onze standpunten</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div></div>
<!-- /wp:cover -->
