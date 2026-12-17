<?php

declare(strict_types=1);

namespace Modules\Chart\Filament\Resources;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Modules\Chart\Models\Chart;
use Modules\Xot\Actions\User\GetUserIdsVisibleToViewerAction;
use Modules\Xot\Actions\User\ScopeRecordsToViewerAction;
use Modules\Xot\Filament\Resources\XotBaseResource;

class ChartResource extends XotBaseResource
{
    // Niente scoping tenant di Filament (il modello non ha relazione
    // `customer` diretta): la segregazione la fa getEloquentQuery().
    protected static bool $isScopedToTenant = false;

    protected static ?string $model = Chart::class;

    /**
     * Solo i grafici dei survey dei gestori di chi guarda (sesto giro
     * laraxot/module_quaeris_fila5#72, REQ-17): il pannello Chart non
     * ha tenancy e `chart::admin` bypassa le policy, quindi la lista
     * elencava i grafici legacy di tutti i gestori. Proprietario da
     * `survey_pdfs` in sottoquery, `post_type` vincolato al survey
     * (alias morph o FQCN legacy); grafici senza survey solo
     * super-admin, fail-closed.
     *
     * @return Builder<Model>
     */
    #[\Override]
    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();

        if (app(GetUserIdsVisibleToViewerAction::class)->execute() === null) {
            return $query;
        }

        return app(ScopeRecordsToViewerAction::class)->execute(
            $query->whereIn('post_type', ['survey_pdf', 'Modules\\Quaeris\\Models\\SurveyPdf']),
            relatedOwner: [
                'foreign_key' => 'post_id',
                'table' => 'survey_pdfs',
                'key' => 'id',
                'owner_column' => 'customer_id',
                'owner' => 'tenant',
            ],
        );
    }
}
