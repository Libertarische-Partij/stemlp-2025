<?php
/**
 * StemLP 2025 — child thema van Twenty Twenty-Five.
 */

defined( 'ABSPATH' ) || exit;

const STEMLP2025_VERSION = '1.13.5';

require_once __DIR__ . '/includes/github-updater.php'; // Updates via GitHub-releases.

/* Stylesheet van het child thema op de site en in de editor. */
add_action(
	'wp_enqueue_scripts',
	static function (): void {
		wp_enqueue_style( 'stemlp-2025', get_stylesheet_uri(), array(), STEMLP2025_VERSION . '.' . (int) filemtime( get_stylesheet_directory() . '/style.css' ) ); // Bestandstijd erbij: na elke upload laden browsers de nieuwe CSS.
	}
);

add_action(
	'after_setup_theme',
	static function (): void {
		add_editor_style( 'style.css' );

		// Dezelfde menulocaties als het oude thema, zodat Weergave > Menu's blijft werken.
		register_nav_menus(
			array(
				'primary'    => 'Hoofdmenu',
				'footer'     => 'Footer menu',
				'footer_cta' => 'Footer call-to-action',
			)
		);
	}
);

add_action(
	'init',
	static function (): void {
		register_block_pattern_category( 'stemlp', array( 'label' => 'Libertaire Partij' ) );

		// Blokstijlen die redacteuren zelf kunnen kiezen in de editor (zijbalk > Stijlen).
		register_block_style( 'core/paragraph', array( 'name' => 'lp-label', 'label' => 'LP label' ) );
		register_block_style( 'core/paragraph', array( 'name' => 'lp-inleiding', 'label' => 'LP inleiding' ) );
		register_block_style( 'core/group', array( 'name' => 'lp-callout', 'label' => 'LP kader' ) );
		register_block_style( 'core/button', array( 'name' => 'lp-orange', 'label' => 'LP oranje' ) );
		register_block_style( 'core/button', array( 'name' => 'lp-white', 'label' => 'LP wit' ) );
		register_block_style( 'core/group', array( 'name' => 'lp-card', 'label' => 'LP kaart' ) );
		register_block_style( 'core/group', array( 'name' => 'lp-rows', 'label' => 'LP rijen' ) );
		register_block_style( 'core/quote', array( 'name' => 'lp-accent', 'label' => 'LP accent' ) );
		register_block_style( 'core/quote', array( 'name' => 'lp-uitgelicht', 'label' => 'LP uitgelicht' ) );
		register_block_style( 'core/quote', array( 'name' => 'lp-groot', 'label' => 'LP groot citaat' ) );
		register_block_style( 'core/heading', array( 'name' => 'lp-streep', 'label' => 'LP oranje streep' ) );
		register_block_style( 'core/list', array( 'name' => 'lp-blokjes', 'label' => 'LP blokjes' ) );
		register_block_style( 'core/list', array( 'name' => 'lp-vinkjes', 'label' => 'LP vinkjes' ) );
		register_block_style( 'core/list', array( 'name' => 'lp-genummerd', 'label' => 'LP genummerd' ) );
		register_block_style( 'core/list', array( 'name' => 'lp-stappen', 'label' => 'LP stappen' ) );
		register_block_style( 'core/list', array( 'name' => 'lp-geen', 'label' => 'Zonder opsommingsteken' ) );
	}
);

/**
 * Bij het activeren van dit thema:
 * 1. menulocaties van het oude thema overnemen;
 * 2. het klassieke hoofdmenu omzetten naar een blok-navigatiemenu voor de header;
 * 3. het logo overnemen als dat nog niet als site-logo is ingesteld.
 */
add_action( 'after_switch_theme', 'stemlp2025_setup_after_switch' );

function stemlp2025_setup_after_switch(): void {
	$old_mods  = get_option( 'theme_mods_stemlp', array() );
	$old_mods  = is_array( $old_mods ) ? $old_mods : array();
	$locations = get_theme_mod( 'nav_menu_locations', array() );
	$old_locs  = $old_mods['nav_menu_locations'] ?? array();

	if ( is_array( $old_locs ) ) {
		foreach ( array( 'primary', 'footer', 'footer_cta' ) as $loc ) {
			if ( empty( $locations[ $loc ] ) && ! empty( $old_locs[ $loc ] ) ) {
				$locations[ $loc ] = (int) $old_locs[ $loc ];
			}
		}
		set_theme_mod( 'nav_menu_locations', $locations );
	}

	if ( ! get_option( 'site_logo' ) && ! empty( $old_mods['custom_logo'] ) ) {
		update_option( 'site_logo', (int) $old_mods['custom_logo'] );
	}

	stemlp2025_create_primary_navigation();
}

function stemlp2025_create_primary_navigation(): int {
	$existing = (int) get_option( 'stemlp2025_primary_nav_id' );
	if ( $existing && 'publish' === get_post_status( $existing ) ) {
		return $existing;
	}

	$locations = get_theme_mod( 'nav_menu_locations', array() );
	$menu      = ! empty( $locations['primary'] ) ? wp_get_nav_menu_object( (int) $locations['primary'] ) : false;
	if ( ! $menu || ! class_exists( 'WP_Classic_To_Block_Menu_Converter' ) ) {
		return 0;
	}

	$blocks = WP_Classic_To_Block_Menu_Converter::convert( $menu );
	if ( is_wp_error( $blocks ) || '' === $blocks ) {
		return 0;
	}

	$nav_id = wp_insert_post(
		array(
			'post_type'    => 'wp_navigation',
			'post_status'  => 'publish',
			'post_title'   => 'Hoofdmenu (StemLP 2025)',
			'post_content' => $blocks,
		),
		true
	);
	if ( is_wp_error( $nav_id ) ) {
		return 0;
	}
	update_option( 'stemlp2025_primary_nav_id', (int) $nav_id, false );
	return (int) $nav_id;
}

/**
 * Het navigatieblok in de header (class "lp-primary-nav") wijst naar het hierboven
 * aangemaakte menu. Zonder dit zou WordPress zelf een willekeurig bestaand menu kiezen.
 */
add_filter(
	'render_block_data',
	static function ( array $block ): array {
		if ( 'core/navigation' !== ( $block['blockName'] ?? '' ) || ! empty( $block['attrs']['ref'] ) ) {
			return $block;
		}
		if ( ! str_contains( (string) ( $block['attrs']['className'] ?? '' ), 'lp-primary-nav' ) ) {
			return $block;
		}
		$nav_id = (int) get_option( 'stemlp2025_primary_nav_id' );
		if ( ! $nav_id || 'publish' !== get_post_status( $nav_id ) ) {
			$nav_id = stemlp2025_create_primary_navigation();
		}
		if ( $nav_id ) {
			$block['attrs']['ref'] = $nav_id;
		}
		return $block;
	}
);

/* Melding als de plugin LP Core ontbreekt: zonder die plugin blijven video's, evenementen enz. leeg. */
add_action(
	'admin_notices',
	static function (): void {
		if ( defined( 'LP_CORE_VERSION' ) || ! current_user_can( 'activate_plugins' ) ) {
			return;
		}
		echo '<div class="notice notice-error"><p><strong>StemLP 2025:</strong> activeer ook de plugin <em>LP Core</em>. Zonder die plugin ontbreken de video\'s, evenementen, standpunten en contactgegevens op de site.</p></div>';
	}
);

/**
 * Tijdlijn (Geschiedenis): een jaartal tussen haakjes aan het eind van een H2,
 * bv. "Het begin (1993)", wordt in het blokje op de tijdlijn gezet.
 * De inhoud in de editor blijft gewoon "Het begin (1993)".
 */
add_filter( 'render_block_core/post-content', function ( $html, $block ) {
	$class = $block['attrs']['className'] ?? '';
	if ( ! preg_match( '/(^|\s)lp-timeline(\s|$)/', $class ) ) {
		return $html;
	}
	return preg_replace_callback(
		'#<h2([^>]*)>(.*?)\s*\((\d{4})\)\s*</h2>#s',
		static function ( $m ) {
			return '<h2' . $m[1] . '><span class="lp-timeline__year">' . $m[3] . '</span>' . $m[2] . '</h2>';
		},
		$html
	);
}, 10, 2 );

/**
 * Patronen: alleen eigen patronen zijn te kiezen.
 * - Patronen die in de editor zijn gemaakt (Weergave → Editor → Patronen) blijven gewoon staan.
 * - Patronen van dit thema (naam begint met "stemlp-2025/") of in de categorie "Libertaire Partij" blijven staan.
 * - Alle andere (WordPress zelf, de online bibliotheek, Twenty Twenty-Five en plugins) worden verborgen.
 */
add_action( 'after_setup_theme', static function () {
	remove_theme_support( 'core-block-patterns' );
}, 20 );
add_filter( 'should_load_remote_block_patterns', '__return_false' );

function stemlp2025_only_own_patterns(): void {
	$registry = WP_Block_Patterns_Registry::get_instance();
	foreach ( $registry->get_all_registered() as $pattern ) {
		$name = $pattern['name'] ?? '';
		$own  = str_starts_with( $name, 'stemlp-2025/' ) || in_array( 'stemlp', (array) ( $pattern['categories'] ?? array() ), true );
		if ( ! $own && $registry->is_registered( $name ) ) {
			$registry->unregister( $name );
		}
	}
}
add_action( 'init', 'stemlp2025_only_own_patterns', 9999 );
add_action( 'rest_api_init', 'stemlp2025_only_own_patterns', 9999 );

/**
 * Externe links in menu's en knoppen: openen in een nieuw venster, met een pijltje en een
 * tekst voor schermlezers. Links naar stemlp.nl en subdomeinen (zoals leden.stemlp.nl) blijven intern.
 */
function stemlp2025_is_external_url( string $url ): bool {
	$host = wp_parse_url( $url, PHP_URL_HOST );
	if ( ! $host ) {
		return false;
	}
	$host = strtolower( $host );
	return 'stemlp.nl' !== $host && ! str_ends_with( $host, '.stemlp.nl' );
}

function stemlp2025_mark_external_link( string $html ): string {
	return preg_replace_callback(
		'/<a\b([^>]*)\bhref="([^"]+)"([^>]*)>(.*?)<\/a>/s',
		static function ( array $m ): string {
			if ( ! stemlp2025_is_external_url( html_entity_decode( $m[2] ) ) || str_contains( $m[1] . $m[3], 'lp-external' ) ) {
				return $m[0];
			}
			$attrs = $m[1] . 'href="' . $m[2] . '"' . $m[3];
			if ( ! str_contains( $attrs, 'target=' ) ) {
				$attrs .= ' target="_blank"';
			}
			if ( ! str_contains( $attrs, 'rel=' ) ) {
				$attrs .= ' rel="noopener"';
			}
			$attrs = str_contains( $attrs, 'class="' ) ? preg_replace( '/class="/', 'class="lp-external ', $attrs, 1 ) : $attrs . ' class="lp-external"';
			$icon  = '' === trim( wp_strip_all_tags( $m[4] ) ) ? '' : '<span class="lp-ext-icon" aria-hidden="true"></span>';
			$inner = '' === $icon ? $m[4] : preg_replace( '/([^\\s<>]+)((?:\\s*<\\/[^>]+>)*\\s*)$/u', '<span class="lp-nowrap">$1' . $icon . '</span>$2', $m[4], 1, $done );
			if ( '' !== $icon && ! $done ) {
				$inner = $m[4] . $icon;
			}
			return '<a' . $attrs . '>' . $inner . '<span class="screen-reader-text"> (externe website, opent in een nieuw venster)</span></a>';
		},
		$html
	);
}

add_filter(
	'render_block',
	static function ( string $html, array $block ): string {
		$name = $block['blockName'] ?? '';
		if ( 'core/navigation-link' === $name || 'core/navigation-submenu' === $name ) {
			return stemlp2025_mark_external_link( $html );
		}
		if ( 'core/button' === $name && str_contains( $html, 'libertairperspectief.nl' ) ) {
			return stemlp2025_mark_external_link( $html );
		}
		return $html;
	},
	10,
	2
);

/* Ook klassieke menu's (de footermenu's via [lp_menu]) krijgen de markering voor externe links. */
add_filter(
	'walker_nav_menu_start_el',
	static fn( string $output ): string => stemlp2025_mark_external_link( $output ),
	10,
	1
);

/* Ook externe links in kieslijsten, verkiezingsinfo en in de inhoud van alle berichten en pagina's markeren. */
add_filter(
	'do_shortcode_tag',
	static function ( string $output, string $tag ): string {
		return in_array( $tag, array( 'lp_kandidaten', 'lp_verkiezing_info' ), true ) ? stemlp2025_mark_external_link( $output ) : $output;
	},
	10,
	2
);
add_filter(
	'the_content',
	static fn( string $content ): string => doing_filter( 'get_the_excerpt' ) || doing_filter( 'wp_trim_excerpt' ) ? $content : stemlp2025_mark_external_link( $content ),
	20
);

/**
 * SVG-logo uit het thema (assets/lp-logo.svg), inline zodat de kleur via CSS (currentColor) te sturen is.
 * Vervangt de afbeelding in het Site Logo-blok; zonder SVG-bestand blijft de gewone PNG staan.
 */
function stemlp2025_logo_svg( string $class = '' ): string {
	static $svg = null;
	if ( null === $svg ) {
		$file = get_stylesheet_directory() . '/assets/lp-logo.svg';
		$svg  = is_readable( $file ) ? trim( (string) file_get_contents( $file ) ) : '';
	}
	if ( '' === $svg ) {
		return '';
	}
	return str_replace( '<svg ', '<svg class="lp-logo-svg ' . esc_attr( $class ) . '" role="img" aria-label="Libertaire Partij" focusable="false" ', $svg );
}

add_filter(
	'render_block_core/site-logo',
	static function ( string $html, array $block ): string {
		$svg = stemlp2025_logo_svg();
		if ( '' === $svg || ! str_contains( $html, '<img' ) ) {
			return $html;
		}
		return preg_replace( '/<img\b[^>]*>/', $svg, $html, 1 );
	},
	10,
	2
);

/* [stemlp_logo] — het SVG-logo als link naar de homepage (voor de footer). */
add_shortcode(
	'stemlp_logo',
	static function ( $atts ): string {
		$atts = shortcode_atts( array( 'class' => '' ), $atts, 'stemlp_logo' );
		$svg  = stemlp2025_logo_svg();
		if ( '' === $svg ) {
			return '';
		}
		return '<a class="lp-logo-link ' . esc_attr( $atts['class'] ) . '" href="' . esc_url( home_url( '/' ) ) . '" rel="home" aria-label="Libertaire Partij, naar de homepage">' . $svg . '</a>';
	}
);

/* Zoekpagina: Nederlandse titel met het aantal resultaten. */
add_shortcode(
	'stemlp_search_title',
	static function (): string {
		global $wp_query;
		$q     = get_search_query();
		$count = (int) ( $wp_query->found_posts ?? 0 );
		$title = '' === $q ? 'Zoeken' : sprintf( 'Zoekresultaten voor “%s”', esc_html( $q ) );
		$html  = '<h1 class="wp-block-heading lp-page-intro__title">' . $title . '</h1>';
		if ( '' !== $q ) {
			$html .= '<p class="lp-search-count">' . esc_html( sprintf( 1 === $count ? '%d resultaat' : '%d resultaten', $count ) ) . '</p>';
		}
		return $html;
	}
);

/* Zoekpagina: soort resultaat (Nieuws, Pagina, Standpunt, ...) als klein label boven de titel van elke kaart. */
add_filter(
	'render_block_core/post-title',
	static function ( string $html, array $block, $instance ): string {
		if ( ! is_search() || ! isset( $instance->context['postId'] ) ) {
			return $html;
		}
		$type   = get_post_type( (int) $instance->context['postId'] );
		$labels = array( 'post' => 'Nieuws', 'page' => 'Pagina', 'standpunt' => 'Standpunt', 'kandidaat' => 'Kandidaat', 'vacature' => 'Vacature', 'tribe_events' => 'Evenement', 'lp_youtube_video' => 'Video' );
		$obj    = $type ? get_post_type_object( $type ) : null;
		$label  = $labels[ $type ] ?? ( $obj ? $obj->labels->singular_name : '' );
		return ( '' === $label ? '' : '<p class="lp-result-type">' . esc_html( $label ) . '</p>' ) . $html;
	},
	10,
	3
);

/* Zoekpagina: zoekwoorden in titel en samenvatting markeren (alleen in tekst, niet in links of attributen). */
function stemlp2025_highlight_terms( string $html ): string {
	$words = array_filter(
		array_map( 'trim', preg_split( '/\s+/', (string) get_search_query( false ) ) ),
		static fn( $w ) => mb_strlen( $w ) >= 2
	);
	if ( ! $words ) {
		return $html;
	}
	$pattern = '/(' . implode( '|', array_map( static fn( $w ) => preg_quote( esc_html( $w ), '/' ), $words ) ) . ')/iu';
	$parts   = preg_split( '/(<[^>]*>)/', $html, -1, PREG_SPLIT_DELIM_CAPTURE );
	foreach ( $parts as $i => $part ) {
		if ( '' !== $part && '<' !== $part[0] ) {
			$parts[ $i ] = preg_replace( $pattern, '<mark class="lp-hl">$1</mark>', $part );
		}
	}
	return implode( '', $parts );
}
add_filter(
	'render_block',
	static function ( string $html, array $block ): string {
		if ( is_search() && in_array( $block['blockName'] ?? '', array( 'core/post-title', 'core/post-excerpt' ), true ) ) {
			return stemlp2025_highlight_terms( $html );
		}
		return $html;
	},
	20,
	2
);

/* Nieuwsbericht-hero: scherpe afbeelding (juiste srcset-maat), direct laden, met voorrang. */
add_filter(
	'render_block_core/post-featured-image',
	static function ( string $html, array $block ): string {
		if ( ! str_contains( $block['attrs']['className'] ?? '', 'lp-post-hero__img' ) ) {
			return $html;
		}
		$html = preg_replace( '/\ssizes="[^"]*"/', ' sizes="(max-width: 781px) 100vw, 50vw"', $html, 1 );
		$html = preg_replace( '/\sloading="lazy"/', '', $html );
		if ( ! str_contains( $html, 'fetchpriority=' ) ) {
			$html = preg_replace( '/<img\b/', '<img fetchpriority="high"', $html, 1 );
		}
		return $html;
	},
	10,
	2
);

/*
 * De thema-shortcodes ook als blok (categorie "Libertaire Partij"), via de blokmodule van LP Core.
 */
add_action(
	'init',
	static function (): void {
		if ( ! function_exists( 'lp_core_register_shortcode_blocks' ) ) {
			return;
		}
		lp_core_register_shortcode_blocks(
			'stemlp',
			array(
				'logo'      => array(
					'title'     => 'LP Logo (SVG)',
					'icon'      => 'format-image',
					'desc'      => 'Het LP-logo als SVG; neemt de tekstkleur over (wit in de footer).',
					'shortcode' => 'stemlp_logo',
					'fields'    => array(
						'class' => array( 'type' => 'text', 'label' => 'Extra CSS-klasse', 'default' => '' ),
					),
				),
				'zoektitel' => array(
					'title'     => 'LP Zoektitel',
					'icon'      => 'search',
					'desc'      => 'De kop van de zoekresultaten: "Zoekresultaten voor …".',
					'shortcode' => 'stemlp_search_title',
					'fields'    => array(),
				),
			)
		);
	},
	26
);

/*
 * Evenementen (The Events Calendar): een kop, tabs "Aankomend / Afgelopen" en de knop "Abonneer op kalender" boven de zoekbalk.
 * Staat in de weergave zelf, zodat hij ook goed blijft als de agenda zonder herladen wisselt.
 */
add_action(
	'tribe_template_before_include:events/v2/components/events-bar',
	static function ( $file, $name, $template ): void {
		$view = ( is_object( $template ) && method_exists( $template, 'get' ) ) ? $template->get( 'view' ) : null;
		$mode = ( $view && method_exists( $view, 'get_context' ) ) ? (string) $view->get_context()->get( 'event_display_mode' ) : '';
		$slug = ( $view && method_exists( $view, 'get_slug' ) ) ? (string) $view->get_slug() : '';
		$past = 'past' === $mode;
		$list = function_exists( 'tribe_get_listview_link' ) ? (string) tribe_get_listview_link() : home_url( '/evenementen/lijst/' );
		$tabs = array(
			array( 'Aankomend', $list, ! $past && 'list' === $slug ),
			array( 'Afgelopen', add_query_arg( 'eventDisplay', 'past', $list ), $past ),
		);
		echo '<div class="lp-events-intro">';
		echo '<p class="is-style-lp-label">Agenda</p>';
		echo '<h1 class="lp-events-intro__title">' . esc_html( $past ? 'Afgelopen evenementen' : 'Evenementen' ) . '</h1>';
		// Inleiding: dezelfde tekst als op de homepage, te bewerken als sjabloononderdeel "Evenementen: inleiding".
		if ( function_exists( 'block_template_part' ) ) {
			block_template_part( 'evenementen-inleiding' );
		}
		echo '<div class="lp-events-intro__acties"><nav class="lp-events-tabs" aria-label="Aankomende of afgelopen evenementen">';
		foreach ( $tabs as $tab ) {
			printf(
				'<a class="lp-events-tabs__tab%s" href="%s" data-js="tribe-events-view-link"%s>%s</a>',
				$tab[2] ? ' is-active' : '',
				esc_url( $tab[1] ),
				$tab[2] ? ' aria-current="page"' : '',
				esc_html( $tab[0] )
			);
		}
		echo '</nav>';
		// De knop van The Events Calendar zelf, hier in plaats van onderaan.
		if ( is_object( $template ) && method_exists( $template, 'template' ) ) {
			$template->template( 'components/ical-link' );
			stemlp2025_abonneerknop_getoond( true );
		}
		echo '</div></div>';
	},
	10,
	3
);

/** Of "Abonneer op kalender" al boven aan de agenda staat. */
function stemlp2025_abonneerknop_getoond( ?bool $zet = null ): bool {
	static $getoond = false;
	if ( null !== $zet ) {
		$getoond = $zet;
	}
	return $getoond;
}

/* Dezelfde knop onderaan de agenda weglaten als hij bovenaan staat. */
add_filter(
	'tribe_template_pre_html:events/v2/components/ical-link',
	static fn( $html ) => stemlp2025_abonneerknop_getoond() ? '' : $html
);

/*
 * Toegankelijkheid (WCAG 2.2 AA)
 * - Menu's in de footer krijgen een naam, zodat schermlezers ze van het hoofdmenu kunnen onderscheiden.
 * - De logolink in de kop zegt waar hij heen gaat.
 */
add_filter(
	'render_block_lp/menu',
	static function ( string $html, array $block ): string {
		$labels = array(
			'footer'     => 'Informatie',
			'footer_cta' => 'Steun ons',
		);
		$loc    = (string) ( $block['attrs']['location'] ?? '' );
		$label  = $labels[ $loc ] ?? ( '' !== $loc ? ucfirst( str_replace( '_', ' ', $loc ) ) : 'Menu' );
		if ( str_contains( $html, '<nav' ) && ! preg_match( '/<nav\b[^>]*aria-label=/', $html ) ) {
			$html = preg_replace( '/<nav\b/', '<nav aria-label="' . esc_attr( $label ) . '"', $html, 1 );
		}
		return $html;
	},
	10,
	2
);

add_filter(
	'render_block_core/site-logo',
	static function ( string $html ): string {
		if ( str_contains( $html, '<a ' ) && ! preg_match( '/<a\b[^>]*aria-label=/', $html ) ) {
			$html = preg_replace( '/<a\b/', '<a aria-label="Libertaire Partij, naar de homepage"', $html, 1 );
		}
		return $html;
	},
	20
);

/*
 * Schermlezers (WCAG 2.2 AA)
 * - 3.2.5 / G201: een link die een nieuw tabblad opent, zegt dat ook (verborgen tekst of in het aria-label).
 * - Een aria-label "undefined …" (fout uit een oude editor) wordt weggehaald, zodat de linktekst wordt voorgelezen.
 */
function stemlp2025_announce_new_tab( string $html ): string {
	if ( is_admin() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) || ! str_contains( $html, '_blank' ) ) {
		return $html;
	}
	$notice = 'opent in een nieuw tabblad';
	return (string) preg_replace_callback(
		'~<a\b([^>]*\btarget=(["\'])_blank\2[^>]*)>(.*?)</a>~is',
		static function ( array $m ) use ( $notice ): string {
			$attrs = preg_replace( '~\saria-label=(["\'])undefined[^"\']*\1~i', '', $m[1] );
			$inner = $m[3];
			if ( str_contains( $inner, 'lp-sr-nieuw' ) || preg_match( '~nieuw(e)? (tab|tabblad|venster)~i', $inner ) ) {
				return '<a' . $attrs . '>' . $inner . '</a>';
			}
			if ( preg_match( '~\saria-label=(["\'])(.*?)\1~is', $attrs, $l ) ) {
				if ( ! preg_match( '~nieuw(e)? (tab|tabblad|venster)~i', $l[2] ) ) {
					$attrs = str_replace( $l[0], ' aria-label="' . esc_attr( rtrim( html_entity_decode( $l[2] ) ) . ' (' . $notice . ')' ) . '"', $attrs );
				}
				return '<a' . $attrs . '>' . $inner . '</a>';
			}
			return '<a' . $attrs . '>' . $inner . '<span class="lp-sr-nieuw screen-reader-text"> (' . $notice . ')</span></a>';
		},
		$html
	);
}
add_filter( 'render_block', static fn( $html ) => is_string( $html ) ? stemlp2025_announce_new_tab( $html ) : $html, 20 );

/* 1.3.1 / 2.4.1: de evenementensjablonen van The Events Calendar hebben geen <main>; dan werkt ook "Ga naar de inhoud" niet. */
foreach ( array( 'tec/archive-events', 'tec/single-event' ) as $stemlp2025_tec_block ) {
	add_filter(
		'render_block_' . $stemlp2025_tec_block,
		static function ( string $html ): string {
			return str_contains( $html, '<main' ) ? $html : '<main id="wp--skip-link--target" tabindex="-1" class="lp-tec-main">' . $html . '</main>';
		}
	);
}

/*
 * 1.3.1 Koppen in Gravity Forms: sectiekoppen zijn altijd h3, ook als de formuliertitel (h2) niet getoond wordt.
 * Dan volgt er een h3 direct op de h1 van de pagina. Zonder zichtbare titel worden sectiekoppen daarom h2.
 */
add_filter(
	'gform_get_form_filter',
	static function ( $form_string ) {
		if ( ! is_string( $form_string ) || str_contains( $form_string, 'gform_title' ) || ! str_contains( $form_string, 'gsection_title' ) ) {
			return $form_string;
		}
		return (string) preg_replace( '~<h3(\s[^>]*class=(["\'])[^"\']*\bgsection_title\b[^>]*)>(.*?)</h3>~is', '<h2$1>$3</h2>', $form_string );
	},
	20
);

/*
 * Link "Ga naar de inhoud" binnen de <header> (landmark), in plaats van los bovenaan de pagina.
 * WordPress zet hem vóór div.wp-site-blocks, buiten elk landmark; toegankelijkheidscheckers melden dat
 * ("alle inhoud moet in een landmark staan"). Het thema zet de link nu zelf als eerste element in de
 * header, en het doel (<main>) krijgt het vertrouwde id plus tabindex="-1", zodat de focus er echt heen gaat.
 */
remove_action( 'wp_enqueue_scripts', 'wp_enqueue_block_template_skip_link' );
remove_action( 'wp_footer', 'the_block_template_skip_link' ); // Verouderde variant, anders komt er alsnog een tweede link.

add_filter(
	'render_block_core/template-part',
	static function ( string $html, array $block ): string {
		if ( 'header' !== ( $block['attrs']['slug'] ?? '' ) || str_contains( $html, 'lp-skip-link' ) ) {
			return $html;
		}
		$link = '<a class="skip-link screen-reader-text lp-skip-link" id="wp-skip-link" href="#wp--skip-link--target">Ga naar de inhoud</a>';
		return (string) preg_replace( '/^(\s*<[a-z]+\b[^>]*>)/i', '$1' . $link, $html, 1 );
	},
	10,
	2
);

add_filter(
	'render_block',
	static function ( $html ) {
		if ( ! is_string( $html ) || ! preg_match( '/^\s*<main\b/i', $html ) ) {
			return $html;
		}
		if ( ! preg_match( '/^\s*<main\b[^>]*\bid=/i', $html ) ) {
			$html = preg_replace( '/^(\s*<main\b)/i', '$1 id="wp--skip-link--target"', $html, 1 );
		}
		if ( ! preg_match( '/^\s*<main\b[^>]*\btabindex=/i', $html ) ) {
			$html = preg_replace( '/^(\s*<main\b)/i', '$1 tabindex="-1"', $html, 1 );
		}
		return $html;
	},
	30
);

/* Het zoekformulier is een landmark (role="search"); met een naam is het te onderscheiden van de menu's. */
add_filter(
	'render_block_core/search',
	static function ( string $html ): string {
		return preg_match( '/<form\b[^>]*aria-label=/i', $html ) ? $html : (string) preg_replace( '/<form\b/i', '<form aria-label="Zoeken op de site"', $html, 1 );
	}
);

/**
 * Editor: bij het sjabloon "Pagina geen titel" staat de titel boven in de editor, maar niet op de site.
 * Dat gaf een dubbele titel naast een hero. De titel wordt dan klein en grijs getoond, met een melding
 * dat hij in de hero hoort (de patronen "Paginakop met titel en slogan ..." tonen hem daar).
 */
add_action(
	'enqueue_block_editor_assets',
	static function (): void {
		wp_register_script( 'stemlp-2025-editor', false, array( 'wp-data', 'wp-notices', 'wp-editor' ), STEMLP2025_VERSION, true );
		wp_enqueue_script( 'stemlp-2025-editor' );
		wp_add_inline_script(
			'stemlp-2025-editor',
			<<<'JS'
( function () {
	var data = window.wp && window.wp.data;
	if ( ! data ) { return; }
	var ID = 'lp-zonder-titel', vorige = null;
	data.subscribe( function () {
		var editor = data.select( 'core/editor' );
		if ( ! editor || ! editor.getCurrentPostType ) { return; }
		var zonder = editor.getEditedPostAttribute( 'template' ) === 'page-no-title';
		var frame = document.querySelector( 'iframe[name="editor-canvas"]' );
		var docs = [ document ];
		try { if ( frame && frame.contentDocument ) { docs.push( frame.contentDocument ); } } catch ( e ) {}
		docs.forEach( function ( d ) { if ( d.body && d.body.classList.contains( ID ) !== zonder ) { d.body.classList.toggle( ID, zonder ); } } );
		if ( zonder === vorige ) { return; }
		vorige = zonder;
		var notices = data.dispatch( 'core/notices' );
		if ( zonder ) {
			notices.createNotice( 'info', 'Sjabloon "Pagina geen titel": de titel bovenaan wordt niet op de site getoond. Gebruik het patroon "Paginakop met titel en slogan" (met of zonder uitgelichte afbeelding) om de titel bovenaan de pagina te tonen.', { id: ID, isDismissible: true } );
		} else {
			notices.removeNotice( ID );
		}
	} );
}() );
JS
		);

		// Homepage en nieuwspagina: hun sjabloon bevat geen pagina-inhoud, dus wat je in de editor typte kwam nooit
		// op de site. Open ze daarom met het sjabloon zichtbaar (zoals de bezoeker het ziet) en leg uit waar je wat aanpast.
		$speciaal = array_filter(
			array(
				(int) get_option( 'page_on_front' )  => array( 'front-page', 'Homepage' ),
				(int) get_option( 'page_for_posts' ) => array( 'home', 'Nieuws (Blog home)' ),
			),
			static fn( $v, $k ) => $k > 0,
			ARRAY_FILTER_USE_BOTH
		);
		$sjablonen = array();
		foreach ( $speciaal as $id => $info ) {
			$sjablonen[ $id ] = array(
				'naam' => $info[1],
				'link' => admin_url( 'site-editor.php?p=' . rawurlencode( '/wp_template/' . get_stylesheet() . '//' . $info[0] ) . '&canvas=edit' ),
			);
		}
		wp_add_inline_script( 'stemlp-2025-editor', 'window.lpSjabloonPaginas = ' . wp_json_encode( $sjablonen ) . ';', 'before' );
		wp_add_inline_script(
			'stemlp-2025-editor',
			<<<'JS'
( function () {
	var data = window.wp && window.wp.data, lijst = window.lpSjabloonPaginas || {};
	if ( ! data ) { return; }
	var klaar = false;
	var stop = data.subscribe( function () {
		var editor = data.select( 'core/editor' );
		if ( klaar || ! editor || ! editor.getCurrentPostId || ! editor.getCurrentPostId() ) { return; }
		var info = lijst[ editor.getCurrentPostId() ];
		klaar = true;
		stop();
		if ( ! info ) { return; }
		if ( editor.getRenderingMode && editor.getRenderingMode() !== 'template-locked' ) {
			data.dispatch( 'core/editor' ).setRenderingMode( 'template-locked' );
		}
		data.dispatch( 'core/notices' ).createNotice(
			'info',
			'Wat je hieronder ziet is de pagina zoals bezoekers hem zien. Deze pagina wordt helemaal door het sjabloon "' + info.naam + '" gevuld: nieuws, evenementen en video’s verschijnen vanzelf zodra je ze onder Berichten, Evenementen of YouTube-video’s publiceert. Tekst die je hier zelf typt komt niet op de site. Vaste teksten, knoppen en de indeling pas je aan in het sjabloon.',
			{ id: 'lp-sjabloonpagina', isDismissible: false, actions: [ { label: 'Sjabloon bewerken', url: info.link } ] }
		);
	} );
}() );
JS
		);
	}
);

/* Homepage en nieuwspagina standaard openen met het sjabloon zichtbaar (aanvulling op het editorscript hierboven). */
add_filter(
	'block_editor_settings_all',
	static function ( array $settings, $context ): array {
		$post = $context->post ?? null;
		if ( $post instanceof WP_Post && in_array( (int) $post->ID, array( (int) get_option( 'page_on_front' ), (int) get_option( 'page_for_posts' ) ), true ) && $post->ID > 0 ) {
			$settings['defaultRenderingMode'] = 'template-locked';
		}
		return $settings;
	},
	10,
	2
);
