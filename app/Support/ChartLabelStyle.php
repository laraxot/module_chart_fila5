<?php

declare(strict_types=1);

namespace Modules\Chart\Support;

/**
 * Token unico dello stile etichette grafici (module_quaeris_fila5#35,
 * decisione D18): datalabels dashboard/PDF e titolo widget standalone
 * usano lo stesso colore testo, dichiarato qui una volta sola nel modulo
 * Chart (proprietario della pipeline grafici). Prima il valore era
 * cablato in BuildQuestionChartOptionsAction e, fuori perimetro, anche
 * nel CSS di RenderChartWidgetHtmlAction.
 */
final class ChartLabelStyle
{
    public const string TEXT_COLOR = '#1e293b';

    public const string BOX_BACKGROUND = 'rgba(241, 245, 249, 0.95)';

    public const string BOX_BORDER = 'rgba(148, 163, 184, 0.5)';
}
