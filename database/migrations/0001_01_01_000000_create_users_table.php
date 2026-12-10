<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * users (Admin & Kader) + sessions.
 * password_reset_tokens bawaan Laravel tidak dibuat: tidak ada fitur lupa password.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('email', 150)->unique();
            $table->string('password');
            $table->enum('role', ['admin', 'kader'])->default('kader');
            // ON UPDATE RESTRICT (bukan CASCADE): MySQL melarang CHECK pada kolom FK yang memiliki
            // referential action (error 3823), sedangkan users_role_posyandu_check memakai kolom ini.
            $table->foreignId('posyandu_id')->nullable()->constrained('posyandus')->restrictOnDelete()->restrictOnUpdate();
            $table->boolean('is_active')->default(true);
            $table->string('avatar_path', 255)->nullable();
            $table->timestamp('last_login_at')->nullable();
            $table->rememberToken();
            $table->timestamps();

            $table->index(['role', 'is_active']);
        });

        if (DB::getDriverName() === 'mysql') {
            // BR-004 & BR-005: admin tanpa Posyandu, kader wajib tepat satu Posyandu.
            DB::statement("ALTER TABLE users ADD CONSTRAINT users_role_posyandu_check CHECK ((role = 'admin' AND posyandu_id IS NULL) OR (role = 'kader' AND posyandu_id IS NOT NULL))");
        }

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('users');
    }
};
