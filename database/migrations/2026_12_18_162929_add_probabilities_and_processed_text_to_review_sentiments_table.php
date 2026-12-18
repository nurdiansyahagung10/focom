<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('review_sentiments', function (Blueprint $table): void {
            $table->json('probabilities')->nullable()->after('confidence_score');
            $table->text('processed_text')->nullable()->after('probabilities');
        });
    }

    public function down(): void
    {
        Schema::table('review_sentiments', function (Blueprint $table): void {
            $table->dropColumn(['probabilities', 'processed_text']);
        });
    }
};
