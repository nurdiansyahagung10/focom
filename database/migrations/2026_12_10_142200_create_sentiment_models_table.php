<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sentiment_models', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 120);
            $table->string('version', 40)->unique();
            $table->string('algorithm', 80)->default('multinomial_naive_bayes');
            $table->decimal('accuracy', 5, 4)->nullable();
            $table->decimal('precision_score', 5, 4)->nullable();
            $table->decimal('recall_score', 5, 4)->nullable();
            $table->decimal('f1_score', 5, 4)->nullable();
            $table->json('metadata')->nullable();
            $table->boolean('is_active')->default(false)->index();
            $table->timestamp('trained_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sentiment_models');
    }
};
