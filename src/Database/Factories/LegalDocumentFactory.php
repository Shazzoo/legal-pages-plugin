<?php

namespace Shazzoo\LegalPages\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Shazzoo\LegalPages\Models\LegalDocument;

/**
 * @extends Factory<LegalDocument>
 */
final class LegalDocumentFactory extends Factory
{
    protected $model = LegalDocument::class;

    public function definition(): array
    {
        $title = fake()->unique()->words(2, true);

        return [
            'title' => Str::ucfirst($title),
            'slug' => Str::slug($title),
            'body' => '<p>'.fake()->paragraph().'</p>',
            'last_updated_at' => now()->toDateString(),
            'is_published' => true,
            'sort_order' => 0,
        ];
    }

    public function unpublished(): static
    {
        return $this->state(['is_published' => false]);
    }
}
