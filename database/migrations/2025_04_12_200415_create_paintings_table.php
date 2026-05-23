<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('paintings', function (Blueprint $table) {
            $table->id();
            $table->string('title_en');
            $table->string('title_de');
            $table->string('title_ua');
            $table->foreignId('author_id')->constrained()->onDelete('cascade');
            $table->integer('year')->nullable();
            $table->string('style')->nullable();
            $table->text('description_en');
            $table->text('description_de');
            $table->text('description_ua');
            $table->json('facts_en')->nullable();
            $table->json('facts_de')->nullable();
            $table->json('facts_ua')->nullable();
            $table->json('color_palette')->nullable();
            $table->enum('orientation', ['horizontal', 'vertical', 'square']);
            $table->decimal('width_cm', 8, 2)->nullable();
            $table->decimal('height_cm', 8, 2)->nullable();
            $table->string('original_size_text')->nullable();
            $table->string('resolution');
            $table->enum('quality', ['high', 'low']);
            $table->boolean('white_label');
            $table->enum('status', ['published', 'draft']);
            $table->string('file_path_original');
            $table->string('file_path_preview');
            $table->decimal('price_print_uah', 8, 2)->nullable();
            $table->decimal('price_print_usd', 8, 2)->nullable();
            $table->decimal('price_print_eur', 8, 2)->nullable();
            $table->decimal('price_gallery_uah', 8, 2)->nullable();
            $table->decimal('price_gallery_usd', 8, 2)->nullable();
            $table->decimal('price_gallery_eur', 8, 2)->nullable();
            $table->string('hash')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('paintings');
    }
};