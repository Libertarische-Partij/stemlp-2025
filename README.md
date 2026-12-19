# StemLP 2025

Child thema van Twenty Twenty-Five met de huisstijl van de Libertaire Partij (kleuren, Raleway, harde schaduwen, hoofdletterkoppen). Werkt samen met LP Core, LP Video en LP Aggregate.

Onderdeel van de website [stemlp.nl](https://stemlp.nl) van de Libertaire Partij.

## Installeren

Download `stemlp-2025.zip` bij de [nieuwste release](https://github.com/Libertarische-Partij/stemlp-2025/releases/latest) en upload die in WordPress via **Weergave → Thema's → Nieuwe toevoegen → Uploaden**.

## Updates

Het thema haalt updates zelf van GitHub (kop `Update URI` in `style.css`, code in `includes/github-updater.php`). Staat er een nieuwe release op GitHub, dan toont WordPress binnen zes uur "update beschikbaar"; via **Dashboard → Updates → Opnieuw controleren** meteen. Bijwerken gaat met één klik, zoals bij elke andere thema-update.

## Nieuwe versie uitbrengen

1. Pas de code aan en verhoog het versienummer in `style.css` en `STEMLP2025_VERSION` in `functions.php`.
2. Commit en push naar `main`. Zet in de commitboodschap wat er is veranderd; dat wordt de toelichting bij de release.
3. De workflow *Release* ziet het nieuwe versienummer, maakt `stemlp-2025.zip` en zet die in een GitHub-release (`v` + versie). Daarna biedt WordPress de update aan.

Pushes zonder nieuw versienummer maken geen release.

## Licentie

GPL-2.0-or-later
