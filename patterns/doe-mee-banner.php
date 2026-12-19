<?php
/**
 * Title: Doe mee-banner
 * Slug: stemlp-2025/doe-mee-banner
 * Categories: stemlp
 * Keywords: doe mee, banner, word lid, word actief, doneer
 * Description: Brede donkerblauwe banner met tekst en de knoppen Word lid, Word actief en Doneer.
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"full","className":"lp-join","layout":{"type":"default"}} -->
<section class="wp-block-group alignfull lp-join"><!-- wp:group {"className":"lp-join__in","layout":{"type":"default"}} -->
<div class="wp-block-group lp-join__in"><!-- wp:group {"className":"lp-join__text-col","layout":{"type":"default"}} -->
<div class="wp-block-group lp-join__text-col"><!-- wp:paragraph {"className":"is-style-lp-label"} -->
<p class="is-style-lp-label">Doe mee</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Meer vrijheid ontstaat niet vanzelf.</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"lp-join__text"} -->
<p class="lp-join__text">Deelname aan de democratische processen is belangrijk om je betrokkenheid kenbaar te maken en invloed te hebben op verandering. Word lid, help mee als vrijwilliger of steun de campagne met een donatie.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"lp-join__portal"} -->
<p class="lp-join__portal">Al lid? <a href="https://leden.stemlp.nl/">Ga naar het ledenportaal →</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:buttons {"className": "lp-join__buttons", "layout": {"type": "flex", "orientation": "vertical", "justifyContent": "stretch"}} -->
<div class="wp-block-buttons lp-join__buttons"><!-- wp:button {"className": "is-style-lp-orange", "metadata": {"bindings": {"url": {"source": "lp-core/pagina", "args": {"key": "lid"}}}}} -->
<div class="wp-block-button is-style-lp-orange"><a class="wp-block-button__link wp-element-button" href="/word-lid/">Word lid</a></div>
<!-- /wp:button -->

<!-- wp:button {"className": "is-style-lp-white", "metadata": {"bindings": {"url": {"source": "lp-core/pagina", "args": {"key": "actief"}}}}} -->
<div class="wp-block-button is-style-lp-white"><a class="wp-block-button__link wp-element-button" href="/word-actief/">Word actief</a></div>
<!-- /wp:button -->

<!-- wp:button {"className": "is-style-lp-white", "metadata": {"bindings": {"url": {"source": "lp-core/pagina", "args": {"key": "doneer"}}}}} -->
<div class="wp-block-button is-style-lp-white"><a class="wp-block-button__link wp-element-button" href="/doneer/">Doneer</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></section>
<!-- /wp:group -->
