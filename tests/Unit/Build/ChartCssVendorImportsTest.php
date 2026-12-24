<?php

declare(strict_types=1);

use function Safe\file_get_contents;
use function Safe\preg_match_all;
use function Safe\realpath;

/*
 * #1284: `resources/css/app.css` importava `../../vendor/filament/...`, cioe'
 * `Modules/Chart/vendor`, che non esiste: la build si fermava se nessuno aveva
 * creato a mano un collegamento a `vendor` dentro il modulo. Il percorso giusto
 * sale di quattro livelli (css -> resources -> Chart -> Modules -> laravel).
 * Il test controlla la profondita' del percorso, non l'esistenza dei file:
 * quella dipende da `composer install`.
 */
test('gli import di Filament nel CSS del modulo puntano al vendor di laravel', function (): void {
    $cssDir = dirname(__DIR__, 3).'/resources/css';
    $css = file_get_contents($cssDir.'/app.css');

    preg_match_all("/@import\\s+'([^']*vendor\\/filament\\/[^']+)'/", $css, $matches);
    expect($matches[1])->not->toBe([]);

    $laravelVendor = dirname(__DIR__, 5).'/vendor';
    foreach ($matches[1] as $import) {
        $prefix = strstr($import, 'vendor/filament/', true);
        expect($prefix)->toBeString();
        $resolved = realpath($cssDir.'/'.$prefix);
        // La cartella che contiene `vendor/` deve essere la radice di laravel, non il modulo.
        expect(rtrim($resolved, '/').'/vendor')->toBe($laravelVendor, $import);
    }
});
