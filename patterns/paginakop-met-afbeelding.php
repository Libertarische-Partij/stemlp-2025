<?php
/**
 * Title: Paginakop met titel, slogan en uitgelichte afbeelding
 * Slug: stemlp-2025/paginakop-met-afbeelding
 * Categories: stemlp
 * Keywords: hero, paginakop, kop, paginatitel, banner, slogan, label, uitgelichte afbeelding, foto
 * Description: Zoals de standpuntpagina's: label, paginatitel en slogan links, de uitgelichte afbeelding rechts. Kies bij het buitenste blok een achtergrondkleur; de tekstkleuren passen zich aan.
 * Post Types: page, post
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","className":"lp-pijler-hero lp-paginahero","backgroundColor":"accent-2","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull lp-pijler-hero lp-paginahero has-accent-2-background-color has-background"><!-- wp:group {"className":"lp-pijler-hero__in","layout":{"type":"default"}} -->
<div class="wp-block-group lp-pijler-hero__in"><!-- wp:group {"className":"lp-pijler-hero__text","layout":{"type":"default"}} -->
<div class="wp-block-group lp-pijler-hero__text"><!-- wp:paragraph {"className":"is-style-lp-label"} -->
<p class="is-style-lp-label">Label</p>
<!-- /wp:paragraph -->

<!-- wp:post-title {"level":1,"className":"lp-pijler-hero__title"} /-->

<!-- wp:paragraph {"className":"lp-pijler-hero__slogan"} -->
<p class="lp-pijler-hero__slogan">Een <u>korte</u> slogan</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:post-featured-image {"sizeSlug":"large","className":"lp-pijler-hero__img"} /-->
</div>
<!-- /wp:group --></section>
<!-- /wp:group -->
