<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('author_id')->constrained('users')->restrictOnDelete()->cascadeOnUpdate();
            $table->string('title', 200);
            $table->string('slug', 220)->unique();
            $table->string('excerpt', 220);
            $table->longText('content');
            $table->text('sources');
            $table->enum('category', ['kms_tumbuh_kembang', 'gizi_nutrisi', 'perkembangan_balita', 'kesehatan_anak']);
            $table->string('thumbnail_preset', 50)->nullable();
            $table->string('thumbnail_path', 255)->nullable();
            $table->enum('status', ['draft', 'published'])->default('draft');
            $table->date('published_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'published_at']);
            $table->index('category');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};
