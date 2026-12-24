<?php

declare(strict_types=1);

use Filament\Facades\Filament;
use Filament\Pages\Page;
use Filament\Panel;
use Modules\Chart\Filament\Pages\Dashboard;
use Modules\Chart\Filament\Pages\DashboardV2;
use Webmozart\Assert\Assert;

/*
 * #1284, story 6167 (Modules/Quaeris/docs/stories/6167-dashboard-doppia-pannelli-xot-chart-1284.story.md).
 * `DashboardV2` estende la Dashboard di Filament senza label propria: nel menu del pannello Chart compariva
 * come «Dashboard», accanto a `Dashboard` del modulo. Ora e' fuori dal menu e resta su `/v2`.
 * Dati sintetici: solo la configurazione del pannello.
 */

it('keeps DashboardV2 reachable at /v2 but out of the chart menu', function (): void {
    $panel = Filament::getPanel('chart::admin');
    Assert::isInstanceOf($panel, Panel::class);

    expect($panel->getPages())->toContain(Dashboard::class)->toContain(DashboardV2::class)
        ->and(DashboardV2::getRoutePath($panel))->toBe('v2')
        ->and(DashboardV2::shouldRegisterNavigation())->toBeFalse()
        ->and(Dashboard::shouldRegisterNavigation())->toBeTrue();
});

it('never shows two chart panel pages under the same label or on the same route', function (): void {
    $panel = Filament::getPanel('chart::admin');
    Assert::isInstanceOf($panel, Panel::class);
    /** @var list<class-string<Page>> $pages */
    $pages = array_values(array_filter(
        $panel->getPages(),
        static fn (mixed $class): bool => is_string($class)
            && str_starts_with($class, 'Modules\\Chart\\')
            && is_subclass_of($class, Page::class)
            && $class::getCluster() === null,
    ));
    $repeated = static fn (array $owners): array => array_filter($owners, static fn (array $classes): bool => count($classes) > 1);

    $byPath = [];
    $byName = [];
    foreach ($pages as $page) {
        $byPath[trim($page::getRoutePath($panel), '/')][] = $page;
        $byName[$page::getRouteName($panel)][] = $page;
    }
    expect($repeated($byPath))->toBe([], 'rotte ripetute nel pannello chart')
        ->and($repeated($byName))->toBe([], 'nomi di rotta ripetuti nel pannello chart');

    $inMenu = array_values(array_filter($pages, static fn (string $page): bool => $page::shouldRegisterNavigation()));
    $originalLocale = app()->getLocale();
    try {
        foreach (['it', 'en', 'de'] as $locale) {
            app()->setLocale($locale);
            $byLabel = [];
            foreach ($inMenu as $page) {
                $labelValue = $page::getNavigationLabel();
                $byLabel[mb_strtolower(is_string($labelValue) ? $labelValue : $labelValue->toHtml())][] = $page;
            }
            expect($repeated($byLabel))->toBe([], "label ripetute nel pannello chart ({$locale})");
        }
    } finally {
        app()->setLocale($originalLocale);
    }
});
