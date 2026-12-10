<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * posyandus dibuat sebelum users karena users.posyandu_id mereferensikannya.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('posyandus', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150)->unique();
            $table->string('slug', 170)->unique();
            $table->text('description');
            $table->string('province', 100);
            $table->string('city', 100);
            $table->string('district', 100);
            $table->string('village', 100);
            $table->string('address', 255);
            $table->string('activity_location', 150);
            $table->string('contact_email', 150)->nullable();
            $table->text('additional_info')->nullable();
            $table->string('photo_path', 255)->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['is_active', 'city', 'district']);
            $table->index('village');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('posyandus');
    }
};
