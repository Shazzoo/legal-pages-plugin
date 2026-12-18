<?php

namespace Shazzoo\LegalPages\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Shazzoo\ContentStudioCore\Models\Page;
use Shazzoo\ContentStudioCore\Support\Seo\Dto\SeoMetadata;
use Shazzoo\ContentStudioCore\Support\Seo\SeoApplier;
use Shazzoo\ContentStudioCore\Support\Theming\ThemeManager;
use Shazzoo\LegalPages\Models\LegalDocument;

final class LegalDocumentController
{
    /**
     * Called by the core frontend router for /{slug} when no CMS page has
     * that slug. A document with a PDF sends visitors to the file.
     */
    public function handle(?string $locale = null, ?string $slug = null): View|RedirectResponse
    {
        $document = LegalDocument::query()
            ->published()
            ->forLocale($locale ?? cms_runtime()['default_lang'] ?? app()->getLocale())
            ->where('slug', trim((string) $slug, '/'))
            ->firstOrFail();

        // Temporary (302): a new version of the PDF gets a new file address.
        if ($document->file) {
            return redirect($document->file->url, 302);
        }

        // The same document in the other languages, for the language switch
        // and the hreflang links.
        $translations = $document->translations()
            ->filter(fn (LegalDocument $translation): bool => $translation->is_published)
            ->mapWithKeys(fn (LegalDocument $translation): array => [$translation->locale => $translation->url()])
            ->all();

        cms_translation_urls($translations);

        app(SeoApplier::class)->apply(new SeoMetadata(
            title: $document->seo_title ?: $document->title,
            description: $document->seo_description,
            canonical: $document->url(),
            // A legal document has no image of its own, so sharing it shows
            // the site's default share image.
            openGraph: array_filter([
                'url' => url($document->url()),
                'image' => media_url(setting('seo_default_og_image_id')),
            ]),
            alternates: collect([$document->locale => $document->url(), ...$translations])
                ->map(fn (string $url, string $locale): array => ['locale' => $locale, 'url' => $url])
                ->values()
                ->all(),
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
