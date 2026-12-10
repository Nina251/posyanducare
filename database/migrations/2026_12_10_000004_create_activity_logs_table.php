<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete()->cascadeOnUpdate();
            $table->string('actor_name', 100);
            $table->string('actor_role', 20);
            $table->foreignId('posyandu_id')->nullable()->constrained('posyandus')->nullOnDelete()->cascadeOnUpdate();
            $table->string('action', 30);
            $table->string('subject_type', 50);
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->string('description', 255);
            $table->timestamp('created_at')->useCurrent();

            $table->index(['posyandu_id', 'created_at']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
