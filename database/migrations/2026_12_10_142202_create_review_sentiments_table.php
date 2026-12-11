<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('review_sentiments', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('review_id')->constrained()->cascadeOnDelete();
            $table->foreignId('sentiment_model_id')->constrained()->cascadeOnDelete();
            $table->string('sentiment_label', 20)->index();
            $table->string('model_version', 40)->index();
            $table->decimal('confidence_score', 5, 4);
            $table->timestamp('predicted_at')->useCurrent();
            $table->timestamps();

            $table->unique(['review_id', 'sentiment_model_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('review_sentiments');
    }
};
