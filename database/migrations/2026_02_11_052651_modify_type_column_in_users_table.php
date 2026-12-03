<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (config('database.default') === 'sqlite') {
            return;
        }

        Schema::table('users', function (Blueprint $table) {
            // DB::statement("ALTER TABLE users MODIFY COLUMN type ENUM('user', 'vendor', 'admin') NOT NULL DEFAULT 'user'");
            // SQLite safe fallback or just raw SQL for MySQL
             \Illuminate\Support\Facades\DB::statement("ALTER TABLE users MODIFY COLUMN type ENUM('user', 'vendor', 'admin') NOT NULL DEFAULT 'user'");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (config('database.default') === 'sqlite') {
            return;
        }
        
        Schema::table('users', function (Blueprint $table) {
             \Illuminate\Support\Facades\DB::statement("ALTER TABLE users MODIFY COLUMN type ENUM('user', 'vendor') NOT NULL DEFAULT 'user'");
        });
    }
};
