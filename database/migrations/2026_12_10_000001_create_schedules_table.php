<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('posyandu_id')->constrained('posyandus')->restrictOnDelete()->cascadeOnUpdate();
            $table->string('title', 150);
            $table->date('date');
            $table->time('start_time');
            $table->time('end_time');
            $table->string('location', 150);
            $table->text('description');
            $table->enum('status', ['akan_datang', 'selesai', 'dibatalkan'])->default('akan_datang');
            $table->enum('publication_status', ['draft', 'published'])->default('published');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete()->cascadeOnUpdate();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete()->cascadeOnUpdate();
            $table->timestamps();

            $table->index(['posyandu_id', 'date']);
            $table->index(['publication_status', 'date']);
            $table->index('status');
        });

        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE schedules ADD CONSTRAINT schedules_time_check CHECK (end_time > start_time)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};
