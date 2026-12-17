<?php

declare(strict_types=1);

namespace Modules\Chart\Filament\Resources;

// use Modules\Chart\Filament\Resources\MixedChartResource\RelationManagers;
// use Filament\Forms;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Modules\Chart\Models\MixedChart;
use Modules\Xot\Actions\User\ScopeRecordsToViewerAction;
use Modules\Xot\Filament\Resources\XotBaseResource;

// use Illuminate\Database\Eloquent\Builder;
// use Illuminate\Database\Eloquent\SoftDeletingScope;

class MixedChartResource extends XotBaseResource
{
    // Niente scoping tenant di Filament (il modello non ha relazione
    // `customer` diretta): la segregazione la fa getEloquentQuery().
    protected static bool $isScopedToTenant = false;

    protected static ?string $model = MixedChart::class;

    /**
     * Solo i grafici misti creati o aggiornati da chi guarda o dai suoi
     * colleghi di gestore (dodicesimo giro laraxot/module_quaeris_fila5#72,
     * REQ-17): il pannello Chart non ha tenancy e `chart::admin` bypassa
     * le policy, e questa risorsa — sorella della ChartResource gia'
     * segregata al sesto giro — elencava nomi e autori dei grafici misti
     * di tutti i gestori. Il grafico misto non porta il gestore: lo
     * restringe chi lo ha creato o aggiornato, stessa regola degli extra
     * Xot; quelli di sistema (nessun autore) restano al solo super-admin,
     * fail-closed; nessun principale nessuna riga.
     *
     * @return Builder<Model>
     */
    #[\Override]
    public static function getEloquentQuery(): Builder
    {
        return app(ScopeRecordsToViewerAction::class)->execute(
            parent::getEloquentQuery(),
            userIdColumns: ['created_by', 'updated_by'],
        );
    }
}
