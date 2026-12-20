<?php
/**
 * Title: Hero met paginatitel en tekst
 * Slug: stemlp-2025/hero-titel-tekst
 * Categories: stemlp
 * Keywords: hero, cover, kop, paginatitel, banner
 * Description: Donkerblauwe banner met de paginatitel en een zin eronder. Bedoeld voor het sjabloon "Pagina geen titel".
 * Post Types: page, post
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:cover {"dimRatio":100,"customOverlayColor":"#03254c","isUserOverlayColor":true,"minHeight":460,"contentPosition":"bottom center","isDark":true,"align":"full","className":"lp-hero"} -->
<div class="wp-block-cover alignfull is-dark has-custom-content-position is-position-bottom-center lp-hero" style="min-height:460px"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-100 has-background-dim" style="background-color:#03254c"></span><div class="wp-block-cover__inner-container"><!-- wp:post-title {"level":1,"className":"lp-title-box"} /-->

<!-- wp:paragraph {"className":"lp-hero__sub"} -->
<p class="lp-hero__sub">Eén zin die zegt waar deze pagina over gaat.</p>
<!-- /wp:paragraph --></div></div>
<!-- /wp:cover -->
