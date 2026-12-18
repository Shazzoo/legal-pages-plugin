<?php

namespace Shazzoo\LegalPages;

use Filament\Actions\Action;
use Filament\Support\Facades\FilamentIcon;
use Filament\Support\Facades\FilamentView;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\View\TablesIconAlias;
use Filament\Tables\View\TablesRenderHook;
use Filament\View\PanelsRenderHook;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\HtmlString;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;
use Shazzoo\ContentStudioCore\Support\Routing\PluginRouteRegistry;
use Shazzoo\ContentStudioCore\Support\Sitemap\SitemapRegistry;
use Shazzoo\LegalPages\Filament\Resources\LegalDocumentResource\Pages\ListLegalDocuments;
use Shazzoo\LegalPages\Http\Controllers\LegalDocumentController;
use Shazzoo\LegalPages\Models\LegalDocument;
use Shazzoo\LegalPages\Sitemap\LegalPagesSitemapGenerator;

final class LegalPagesServiceProvider extends ServiceProvider
{
    public function boot(PluginRouteRegistry $pluginRoutes, SitemapRegistry $sitemaps): void
    {
        $basePath = dirname(__DIR__);

        $sitemaps->register(LegalPagesSitemapGenerator::class);

        $this->loadMigrationsFrom($basePath.'/database/migrations');
        $this->loadViewsFrom($basePath.'/resources/views', 'legal-pages');

        // Core registers component namespaces under the install folder name
        // (legal-pages-plugin); block types use the plugin slug.
        Blade::componentNamespace('Shazzoo\\LegalPages\\View\\Components', 'legal-pages');

        // Each document lives at /{slug}. The core frontend router tries CMS
        // pages first, so a page with the same slug always wins.
        if (Schema::hasTable((new LegalDocument)->getTable())) {
            foreach (LegalDocument::query()->distinct()->pluck('slug') as $slug) {
                $pluginRoutes->register($slug, LegalDocumentController::class);
            }
        }

        $this->moveReorderTriggerNextToFilters();
        $this->styleReorderHandles();
        $this->addDoneButtonBelowTable();
    }

    /**
     * Puts the reorder button to the right of the filter button instead of on
     * the left of the toolbar. The table hides the default button with
     * display: none, so the button gets its attributes reset here.
     */
    private function moveReorderTriggerNextToFilters(): void
    {
        FilamentView::registerRenderHook(
            TablesRenderHook::TOOLBAR_COLUMN_MANAGER_TRIGGER_AFTER,
            function (): string {
                $livewire = Livewire::current();
                $table = $livewire->getTable();

                return $table->isReorderable()
                    ? $table->getReorderRecordsTriggerAction($livewire->isTableReordering())->extraAttributes(['class' => 'fi-force-enabled'])->toHtml()
                    : '';
            },
            scopes: ListLegalDocuments::class,
        );
    }

    /**
     * Shows a grip icon with a hand cursor on the drag handles while
     * reordering. Only on this list page; other tables keep Filament's icon.
     */
    private function styleReorderHandles(): void
    {
        FilamentView::registerRenderHook(
            TablesRenderHook::TOOLBAR_START,
            function (): string {
                FilamentIcon::register([
                    TablesIconAlias::REORDER_HANDLE => new HtmlString('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" style="width: 1.25rem; height: 1.25rem" aria-hidden="true"><circle cx="9" cy="5" r="1.5"/><circle cx="9" cy="12" r="1.5"/><circle cx="9" cy="19" r="1.5"/><circle cx="15" cy="5" r="1.5"/><circle cx="15" cy="12" r="1.5"/><circle cx="15" cy="19" r="1.5"/></svg>'),
                ]);

                return '';
            },
            scopes: ListLegalDocuments::class,
        );

        FilamentView::registerRenderHook(
            PanelsRenderHook::STYLES_AFTER,
            fn (): string => '<style>'
                .'.fi-ta-reorder-handle.fi-icon-btn { cursor: grab; } .fi-ta-reorder-handle.fi-icon-btn:active { cursor: grabbing; }'
                .'.fi-ta-reorder-indicator { position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px; overflow: hidden; clip: rect(0, 0, 0, 0); white-space: nowrap; border: 0; }'
                .'</style>',
            scopes: ListLegalDocuments::class,
        );
    }

    /**
     * A "done" button below the table, like on an edit page, while reordering. Every drag is
     * already saved; the button closes reorder mode.
     */
    private function addDoneButtonBelowTable(): void
    {
        FilamentView::registerRenderHook(
            PanelsRenderHook::RESOURCE_PAGES_LIST_RECORDS_TABLE_AFTER,
            function (): string {
                $livewire = Livewire::current();

                if (! $livewire->isTableReordering()) {
                    return '';
                }

                $button = Action::make('finishReordering')
                    ->label(__('Klaar'))
                    ->icon(Heroicon::Check)
                    ->action('toggleTableReordering')
                    ->table($livewire->getTable())
                    ->extraAttributes(['class' => 'fi-force-enabled']);

                return '<div>'.$button->toHtml().'</div>';
            },
            scopes: ListLegalDocuments::class,
        );
    }
}
