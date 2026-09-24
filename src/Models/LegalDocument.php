<?php

namespace Shazzoo\LegalPages\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Shazzoo\LegalPages\Database\Factories\LegalDocumentFactory;

final class LegalDocument extends Model
{
    /** @use HasFactory<LegalDocumentFactory> */
    use HasFactory;

    protected $table = 'content_studio_legal_documents';

    protected $fillable = [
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

    public function url(): string
    {
        return url($this->slug);
    }

    protected static function newFactory(): LegalDocumentFactory
    {
        return LegalDocumentFactory::new();
    }
}
