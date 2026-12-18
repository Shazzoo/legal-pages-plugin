<?php

namespace Shazzoo\LegalPages\Sitemap;

use Shazzoo\ContentStudioCore\Support\Sitemap\Contracts\SitemapGeneratorInterface;
use Shazzoo\ContentStudioCore\Support\Sitemap\SitemapBuilder;
use Shazzoo\LegalPages\Models\LegalDocument;

/**
 * Every published legal document, with its translations as alternates. A
 * document with a PDF only redirects to the file, so it stays out.
 */
final class LegalPagesSitemapGenerator implements SitemapGeneratorInterface
{
    public function generate(SitemapBuilder $sitemap): void
    {
        $documents = LegalDocument::query()->published()->whereNull('file_id')->orderBy('sort_order')->get();

        foreach ($documents as $document) {
            $alternates = $documents
                ->filter(fn (LegalDocument $other): bool => filled($document->translation_key) && $other->translation_key === $document->translation_key)
                ->map(fn (LegalDocument $translation): array => ['locale' => $translation->locale, 'url' => url($translation->url())])
                ->values()
                ->all();

            $sitemap->addUrl(
                index: 'legal-pages',
                url: url($document->url()),
                lastmod: $document->updated_at,
                alternates: count($alternates) > 1 ? $alternates : [],
            );
        }
    }
}
