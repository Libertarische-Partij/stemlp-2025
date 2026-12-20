<?php
/**
 * Title: Evenementen met knop
 * Slug: stemlp-2025/sectie-evenementen
 * Categories: stemlp
 * Keywords: evenementen, agenda, overzicht
 * Description: Kop, de eerstvolgende evenementen en een knop naar de agenda.
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"section","align":"wide","className":"lp-section","layout":{"type":"default"}} -->
<section class="wp-block-group alignwide lp-section"><!-- wp:heading {"style":{"typography":{"textAlign":"center"}}} -->
<h2 class="wp-block-heading has-text-align-center">Evenementen</h2>
<!-- /wp:heading -->

<!-- wp:template-part {"slug":"evenementen-inleiding"} /-->

<!-- wp:lp/evenementen {"count": 3} /-->

<!-- wp:buttons {"layout": {"type": "flex", "justifyContent": "center"}} -->
<div class="wp-block-buttons"><!-- wp:button {"metadata": {"bindings": {"url": {"source": "lp-core/pagina", "args": {"key": "evenementen"}}}}} -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/evenementen/">Meer evenementen</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></section>
<!-- /wp:group -->
