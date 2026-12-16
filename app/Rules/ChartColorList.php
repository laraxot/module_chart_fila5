<?php

declare(strict_types=1);

namespace Modules\Chart\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Translation\PotentiallyTranslatedString;

use function Safe\preg_match;

/**
 * Contratto di `charts.list_color` (laraxot/module_quaeris_fila5#35): una LISTA di colori separati da virgole,
 * un colore per categoria a rotazione. Lo leggono cosi' sia la pipeline Chart.js
 * (`BuildQuestionChartColorsAction`, che spezza sulle virgole) sia JpGraph (`explode(',', ...)`), e il repeater
 * `chart_colors` del form QuestionChart lo costruisce con `implode(',')`: il campo singolo che restava ambiguo era
 * il `TextInput` libero dei form Chart, dove `rgba(1, 2, 3, 0.5)` diventava quattro pezzi non colore e un refuso
 * arrivava al grafico in silenzio, disegnato col colore di difetto.
 *
 * Ammessi: esadecimale (`#rgb`, `#rrggbb`, `#rrggbbaa`) e i nomi di colore CSS. I nomi non sono un vezzo: il
 * default storico e' `darkgreen,darkgray` (`HasChartTrait::chart()` withDefault) e JpGraph li capisce; una regola
 * solo-esadecimale come `ChartPalette` del gestore (ADR Quaeris 0243, campo nuovo senza legacy) rifiuterebbe di
 * salvare un grafico esistente aperto e richiuso senza toccare i colori. Un nome che CSS non conosce (`rosso`)
 * resta rifiutato e nominato nel messaggio: e' proprio il refuso da intercettare.
 */
final class ChartColorList implements ValidationRule
{
    /** La colonna e' `string(255)` (create_charts_table): oltre, il database tronca o rifiuta. */
    public const int MAX_LENGTH = 255;

    private const string HEX_COLOR = '/\A#(?:[0-9a-fA-F]{3}|[0-9a-fA-F]{6}|[0-9a-fA-F]{8})\z/';

    /** @var list<string> nomi di colore CSS (CSS Color 4), piu' `transparent` */
    private const array NAMED_COLORS = [
        'aliceblue', 'antiquewhite', 'aqua', 'aquamarine', 'azure', 'beige', 'bisque', 'black',
        'blanchedalmond', 'blue', 'blueviolet', 'brown', 'burlywood', 'cadetblue', 'chartreuse', 'chocolate',
        'coral', 'cornflowerblue', 'cornsilk', 'crimson', 'cyan', 'darkblue', 'darkcyan', 'darkgoldenrod',
        'darkgray', 'darkgreen', 'darkgrey', 'darkkhaki', 'darkmagenta', 'darkolivegreen', 'darkorange', 'darkorchid',
        'darkred', 'darksalmon', 'darkseagreen', 'darkslateblue', 'darkslategray', 'darkslategrey', 'darkturquoise', 'darkviolet',
        'deeppink', 'deepskyblue', 'dimgray', 'dimgrey', 'dodgerblue', 'firebrick', 'floralwhite', 'forestgreen',
        'fuchsia', 'gainsboro', 'ghostwhite', 'gold', 'goldenrod', 'gray', 'green', 'greenyellow',
        'grey', 'honeydew', 'hotpink', 'indianred', 'indigo', 'ivory', 'khaki', 'lavender',
        'lavenderblush', 'lawngreen', 'lemonchiffon', 'lightblue', 'lightcoral', 'lightcyan', 'lightgoldenrodyellow', 'lightgray',
        'lightgreen', 'lightgrey', 'lightpink', 'lightsalmon', 'lightseagreen', 'lightskyblue', 'lightslategray', 'lightslategrey',
        'lightsteelblue', 'lightyellow', 'lime', 'limegreen', 'linen', 'magenta', 'maroon', 'mediumaquamarine',
        'mediumblue', 'mediumorchid', 'mediumpurple', 'mediumseagreen', 'mediumslateblue', 'mediumspringgreen', 'mediumturquoise', 'mediumvioletred',
        'midnightblue', 'mintcream', 'mistyrose', 'moccasin', 'navajowhite', 'navy', 'oldlace', 'olive',
        'olivedrab', 'orange', 'orangered', 'orchid', 'palegoldenrod', 'palegreen', 'paleturquoise', 'palevioletred',
        'papayawhip', 'peachpuff', 'peru', 'pink', 'plum', 'powderblue', 'purple', 'rebeccapurple',
        'red', 'rosybrown', 'royalblue', 'saddlebrown', 'salmon', 'sandybrown', 'seagreen', 'seashell',
        'sienna', 'silver', 'skyblue', 'slateblue', 'slategray', 'slategrey', 'snow', 'springgreen',
        'steelblue', 'tan', 'teal', 'thistle', 'tomato', 'turquoise', 'violet', 'wheat',
        'white', 'whitesmoke', 'yellow', 'yellowgreen', 'transparent',
    ];

    /**
     * Le voci non vuote della lista, ripulite dagli spazi.
     *
     * @return list<string>
     */
    public static function entries(string $listColor): array
    {
        return array_values(array_filter(array_map('trim', explode(',', $listColor)), static fn (string $entry): bool => $entry !== ''));
    }

    /**
     * Perche' una lista non va bene: `null` se va bene (anche vuota), altrimenti il motivo con quel che serve a scriverlo.
     *
     * @return array{key: string, replace: array<string, int|string>}|null
     */
    public static function problem(mixed $value): ?array
    {
        if ($value === null || (is_string($value) && trim($value) === '')) {
            return null;
        }

        if (! is_string($value)) {
            return ['key' => 'chart::chart.validation.list_color.format', 'replace' => ['entries' => get_debug_type($value)]];
        }

        if (mb_strlen($value) > self::MAX_LENGTH) {
            return ['key' => 'chart::chart.validation.list_color.too_long', 'replace' => ['max' => self::MAX_LENGTH]];
        }

        $invalid = array_values(array_filter(self::entries($value), static fn (string $entry): bool => ! self::isColor($entry)));
        if ($invalid !== []) {
            return ['key' => 'chart::chart.validation.list_color.format', 'replace' => ['entries' => implode(', ', $invalid)]];
        }

        return null;
    }

    /**
     * La lista da applicare al grafico, o `null` se non ce n'e' una utilizzabile.
     *
     * La regola vale solo al salvataggio: un valore gia' in database prima della regola (o scritto senza il form)
     * non passa da li'. In lettura una lista non valida si ignora per intero, cosi' il grafico torna ai suoi colori
     * di difetto e al semaforo invece di disegnare pezzi di `rgba(...)` col colore di difetto: stesso trattamento
     * della palette del gestore (`ChartPalette::usable()`, module_quaeris_fila5#35).
     */
    public static function usable(mixed $value): ?string
    {
        if (! is_string($value) || trim($value) === '' || self::problem($value) !== null) {
            return null;
        }

        $entries = self::entries($value);

        // Solo virgole: passa la regola ma non ha colori, e applicata spegnerebbe il semaforo per niente.
        return $entries === [] ? null : implode(',', $entries);
    }

    private static function isColor(string $entry): bool
    {
        return preg_match(self::HEX_COLOR, $entry) === 1
            || in_array(mb_strtolower($entry), self::NAMED_COLORS, true);
    }

    /**
     * @param  Closure(string, ?string=): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $problem = self::problem($value);
        if ($problem !== null) {
            $fail($problem['key'])->translate($problem['replace']);
        }
    }
}
