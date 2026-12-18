<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('content_studio_legal_documents', function (Blueprint $table): void {
            $table->foreignId('file_id')->nullable()->after('body')->constrained('media')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('content_studio_legal_documents', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('file_id');
        });
    }
};
