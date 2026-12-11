<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('rating')->index();
            $table->text('original_review_text');
            $table->text('review_text');
            $table->boolean('is_edited')->default(false);
            $table->boolean('is_visible')->default(true)->index();
            $table->string('moderation_note', 255)->nullable();
            $table->timestamp('edited_at')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'product_id', 'order_id']);
            $table->index(['product_id', 'is_visible', 'rating']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
