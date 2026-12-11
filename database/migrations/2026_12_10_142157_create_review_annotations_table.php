<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('review_annotations', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('review_id')->constrained()->cascadeOnDelete();
            $table->foreignId('annotator_id')->constrained('users')->restrictOnDelete();
            $table->string('sentiment_label', 20)->index();
            $table->text('notes')->nullable();
            $table->timestamp('annotated_at')->useCurrent();
            $table->timestamps();

            $table->unique(['review_id', 'annotator_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('review_annotations');
    }
};
