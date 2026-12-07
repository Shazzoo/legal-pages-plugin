<?php

namespace Shazzoo\LegalPages;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use Shazzoo\ContentStudioCore\Support\Routing\PluginRouteRegistry;
use Shazzoo\ContentStudioCore\Support\Sitemap\SitemapRegistry;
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
    }
}
