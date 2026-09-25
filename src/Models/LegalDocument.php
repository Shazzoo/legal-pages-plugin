<?php

namespace Shazzoo\LegalPages\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Shazzoo\ContentStudioCore\Support\Localization\HasTranslations;
use Shazzoo\LegalPages\Database\Factories\LegalDocumentFactory;

final class LegalDocument extends Model
{
    /** @use HasFactory<LegalDocumentFactory> */
    use HasFactory;

    use HasTranslations;

    protected $table = 'content_studio_legal_documents';

    protected $fillable = [
        'locale',
        'translation_key',
        'title',
        'slug',
        'body',
        'last_updated_at',
        'is_published',
        'seo_title',
        'seo_description',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'last_updated_at' => 'date',
            'is_published' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * @param  Builder<LegalDocument>  $query
     */
    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }

    /**
     * The document's page, with the language code in front for a language
     * other than the default.
     */
    public function url(): string
    {
        return cms_route('page', ['locale' => $this->locale, 'slug' => $this->slug]);
    }

    protected static function newFactory(): LegalDocumentFactory
    {
        return LegalDocumentFactory::new();
    }
}
