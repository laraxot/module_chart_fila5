---
title: "Build Degli Asset Del Modulo Chart"
type: note
tags: [frontend, vite, tailwind, filament, build]
created: 2026-12-23
updated: 2026-12-23
qmd: "chart build asset vite app.css vendor filament manifest public assets"
issues: [1284]
discussions: []
---

# Build degli asset del modulo Chart

`AdminPanelProvider` registra due file letti dal manifest di Vite
(`Vite::asset(..., 'assets/chart')`): `resources/js/filament-chart-js-plugins.js`
(plugin di Chart.js, tra cui le etichette dei grafici a ciambella) e
`resources/css/app.css`.

```bash
cd laravel/Modules/Chart && npm ci && npm run build
```

L'output va in `Modules/Chart/public/` (`manifest.json` + `assets/`) ed e'
servito da `public_html/assets/chart` tramite symlink (`php artisan xot:module-link`).

## Correzioni del 2026-12-23 (#1284)

- `app.css` importava `../../vendor/filament/...`: da `resources/css` quel percorso
  e' `Modules/Chart/vendor`, che non esiste, e la build si fermava senza un
  collegamento a `vendor` creato a mano nel modulo. Ora gli import salgono a
  `laravel/vendor` (`../../../../vendor/filament/...`). Serve un `composer install`
  completo: i CSS di Filament stanno nei pacchetti `filament/*`.
- La regola `assets/` del `.gitignore` della radice ignorava anche
  `Modules/Chart/public/assets`: era versionato solo `manifest.json`, che punta a
  file con hash (`assets/app-5_G3HU4v.css`, ...) assenti dopo il clone. La regola
  e' ora `/assets/`.

## Da fare

- Ricompilare in un ambiente con `laravel/vendor` completo e committare
  `public/assets/` insieme al nuovo `manifest.json`. Il 23/12/2026 non e' stato
  possibile: il `vendor` disponibile aveva le cartelle `filament/*` vuote.
- Decidere se `app.css` debba ancora includere tutto il CSS di Filament: il
  pannello carica gia' il proprio, e caricarlo due volte puo' scavalcare il tema.

Guardia: `tests/Unit/Build/ChartCssVendorImportsTest.php`.
