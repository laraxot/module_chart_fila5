# Chart — grafici per Laraxot

Modulo grafici dell’ecosistema Laraxot: definizioni di grafico e widget Filament per visualizzare in dashboard i dati prodotti dagli altri moduli.

## Perché esiste

Ogni modulo ha dati da mostrare: Chart è il mattoncino unico per trasformarli in grafici e widget, invece di una libreria diversa in ogni pannello.

## Cosa fa

- Modelli verificati: `Chart` e `MixedChart` in `app/Models`.
- Dipendenze reali in `composer.json`: `amenadiel/jpgraph` e componenti Filament 5 (tables, schemas, forms, infolists, actions, notifications, widgets, support).
- Struttura modulo completa: `config/`, `database/`, `lang/`, `resources/`, `routes/`, `tests/`, `docs/`.

## Confini — cosa non fa

- Non produce i dati: li legge dai moduli di dominio dell’app ospite.
- Non è un sistema di reportistica documentale: export e documenti vivono altrove (Media/Billing secondo confine).
- Tipi di grafico effettivamente supportati da verificare nel codice: il README attuale promette più di quanto provato qui.

## Stack e requisiti

- Laravel con Filament 5.
- `amenadiel/jpgraph ^4.1`.
- `composer.json`: nome ancora `laraxot/module_chart_fila3`, licenza MIT — da allineare a fila5.

## Installazione e uso

Si installa come modulo nwidart dentro una base Laraxot; i grafici si definiscono e si espongono come widget nel pannello Filament dell’app ospite. Dettagli da verificare in `docs/`.

## Documentazione

Documentazione in `docs/`; changelog in `CHANGELOG.md`.

## Sviluppo

- Branch di lavoro: `develop`.
- Prima di modificare: leggere `docs/` se presente e rispettare le convenzioni Laraxot (moduli grandi e chiari, niente duplicati di dominio).
- Contributi via issue e pull request su GitHub, con descrizione del cambiamento e verifica effettuata.

## Licenza

MIT (dichiarata in `composer.json` e `LICENSE`).
