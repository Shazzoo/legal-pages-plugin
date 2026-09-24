<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('content_studio_legal_documents', function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->longText('body')->nullable();
            $table->date('last_updated_at')->nullable();
            $table->boolean('is_published')->default(false);
            $table->string('seo_title')->nullable();
            $table->text('seo_description')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        // The four documents every site needs. They start empty and
        // unpublished, so nothing goes live before the text is written.
        $now = now();
        $documents = [
            ['title' => 'Algemene voorwaarden', 'slug' => 'algemene-voorwaarden'],
            ['title' => 'Disclaimer', 'slug' => 'disclaimer'],
            ['title' => 'Responsible disclosure', 'slug' => 'responsible-disclosure'],
            ['title' => 'Privacyverklaring', 'slug' => 'privacyverklaring'],
        ];

        foreach ($documents as $index => $document) {
            DB::table('content_studio_legal_documents')->insert([
                ...$document,
                'sort_order' => $index + 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('content_studio_legal_documents');
    }
};
