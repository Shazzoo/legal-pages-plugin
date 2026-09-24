<?php

namespace Shazzoo\LegalPages;

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use Shazzoo\ContentStudioCore\Support\Routing\PluginRouteRegistry;
use Shazzoo\LegalPages\Http\Controllers\LegalDocumentController;
use Shazzoo\LegalPages\Models\LegalDocument;

final class LegalPagesServiceProvider extends ServiceProvider
{
    public function boot(PluginRouteRegistry $pluginRoutes): void
    {
        $basePath = dirname(__DIR__);

        $this->loadMigrationsFrom($basePath.'/database/migrations');
        $this->loadViewsFrom($basePath.'/resources/views', 'legal-pages');

        // Each document lives at /{slug}. The core frontend router tries CMS
        // pages first, so a page with the same slug always wins.
        if (Schema::hasTable((new LegalDocument)->getTable())) {
            foreach (LegalDocument::query()->pluck('slug') as $slug) {
                $pluginRoutes->register($slug, LegalDocumentController::class);
            }
        }
    }
}
