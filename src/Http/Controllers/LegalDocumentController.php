<?php

namespace Shazzoo\LegalPages\Http\Controllers;

use Illuminate\Contracts\View\View;
use Shazzoo\ContentStudioCore\Models\Page;
use Shazzoo\ContentStudioCore\Support\Seo\Dto\SeoMetadata;
use Shazzoo\ContentStudioCore\Support\Seo\SeoApplier;
use Shazzoo\ContentStudioCore\Support\Theming\ThemeManager;
use Shazzoo\LegalPages\Models\LegalDocument;

final class LegalDocumentController
{
    /**
     * Called by the core frontend router for /{slug} when no CMS page has
     * that slug.
     */
    public function handle(?string $locale = null, ?string $slug = null): View
    {
        $document = LegalDocument::query()
            ->published()
            ->where('slug', trim((string) $slug, '/'))
            ->firstOrFail();

        app(SeoApplier::class)->apply(new SeoMetadata(
            title: $document->seo_title ?: $document->title,
            description: $document->seo_description,
            canonical: $document->url(),
        ));

        $themeSlug = app(ThemeManager::class)->active()['slug'] ?? null;

        // An unsaved page renders the document through the theme's normal page
        // template, so it gets the site's header, footer and layout.
        $page = (new Page)->forceFill([
            'title' => $document->title,
            'template_key' => 'default',
            // The document block shows its own title.
            'template_settings' => ['show_page_title' => false],
            'content' => [[
                'type' => 'legal-pages.document',
                'data' => [
                    'title' => $document->title,
                    'body' => $document->body,
                    'last_updated_at' => $document->last_updated_at?->toDateString(),
                ],
            ]],
        ]);

        return view()->first(array_filter([
            $themeSlug ? "{$themeSlug}::templates.default" : null,
            'templates.default',
        ]), [
            'page' => $page,
            'pageBlocks' => $page->content,
            'template' => 'default',
            'layout' => $themeSlug ? "{$themeSlug}::layouts.app" : 'layouts.guest',
        ]);
    }
}
