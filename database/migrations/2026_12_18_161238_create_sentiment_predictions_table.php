<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('sentiment_predictions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('review_id')
                ->constrained('reviews')
                ->cascadeOnDelete();

            $table->string('sentiment', 20);
            $table->decimal('confidence', 8, 7);
            $table->json('probabilities');

            $table->string('model_version', 50);
            $table->timestamp('predicted_at');

            $table->timestamps();

            $table->index(['sentiment', 'predicted_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sentiment_predictions');
    }
};
