<?php

declare(strict_types=1);

use Modules\Chart\Rules\ChartColorList;

/*
 * laraxot/module_quaeris_fila5#35: `list_color` e' una lista separata da virgole (la leggono cosi' Chart.js e
 * JpGraph, la costruisce cosi' il repeater `chart_colors`), ma i form Chart la editavano con un TextInput libero:
 * `rgba(1, 2, 3, 0.5)` diventava quattro pezzi non colore, disegnati in silenzio col colore di difetto.
 * La regola e' pura (niente database ne' applicazione): si prova su `problem()` e `usable()`.
 */

test('una lista vuota o assente va bene: colori di difetto', function (mixed $value): void {
    expect(ChartColorList::problem($value))->toBeNull();
})->with(['null' => [null], 'vuota' => [''], 'spazi' => ['   ']]);

test('esadecimali a tre, sei e otto cifre vanno bene, con spazi e virgola finale', function (): void {
    expect(ChartColorList::problem('#d60021, #2563EB,#abc , #11223344,'))->toBeNull();
});

test('i nomi di colore CSS legacy vanno bene: e il default storico darkgreen,darkgray', function (): void {
    expect(ChartColorList::problem('darkgreen,darkgray'))->toBeNull()
        ->and(ChartColorList::problem('red, Blue, rebeccapurple, transparent'))->toBeNull();
});

test('un colore che non e ne esadecimale ne un nome CSS e nominato nel messaggio', function (string $listColor, string $expected): void {
    $problem = ChartColorList::problem($listColor);

    expect($problem)->not->toBeNull()
        ->and($problem['key'] ?? null)->toBe('chart::chart.validation.list_color.format')
        ->and($problem['replace']['entries'] ?? null)->toBe($expected);
})->with([
    'nome italiano' => ['#d60021, rosso', 'rosso'],
    'cifre sbagliate' => ['#12, #1234567', '#12, #1234567'],
    'senza cancelletto' => ['d60021', 'd60021'],
    // Le virgole dentro rgba() spezzano la voce: sono i pezzi, non il colore, a risultare non validi.
    'rgba' => ['rgba(1, 2, 3, 0.5)', 'rgba(1, 2, 3, 0.5)'],
    'script' => ['red;}</script>', 'red;}</script>'],
]);

test('un valore che non e una stringa e respinto', function (): void {
    expect(ChartColorList::problem(['#fff']))->toMatchArray(['key' => 'chart::chart.validation.list_color.format']);
});

test('oltre la lunghezza della colonna e respinto, al limite va bene', function (): void {
    $atLimit = str_repeat('#ffffff,', 31).'#ffffff';
    expect(mb_strlen($atLimit))->toBe(ChartColorList::MAX_LENGTH)
        ->and(ChartColorList::problem($atLimit))->toBeNull()
        ->and(ChartColorList::problem($atLimit.',#fff'))
        ->toBe(['key' => 'chart::chart.validation.list_color.too_long', 'replace' => ['max' => ChartColorList::MAX_LENGTH]]);
});

test('in lettura una lista valida si applica ripulita, una non valida o vuota si ignora per intero', function (mixed $saved, ?string $expected): void {
    expect(ChartColorList::usable($saved))->toBe($expected);
})->with([
    'valida con spazi e virgola finale' => ['#d60021, #2563EB ,', '#d60021,#2563EB'],
    'nomi legacy' => ['darkgreen, darkgray', 'darkgreen,darkgray'],
    // Salvata prima della regola: non si applica nemmeno il primo colore buono.
    'rgba salvata prima della regola' => ['#d60021, rgba(1, 2, 3, 0.5)', null],
    'nome non CSS' => ['rosso', null],
    'vuota' => ['  ', null],
    'solo virgole' => [' , ,', null],
    'assente' => [null, null],
]);
