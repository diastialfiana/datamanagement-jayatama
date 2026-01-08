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
        // Using raw SQL for compatibility assurance without doctrine/dbal
        // This assumes MySQL/MariaDB which is standard for XAMPP
        \Illuminate\Support\Facades\DB::statement('ALTER TABLE documents MODIFY deskripsi TEXT NULL');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert to NOT NULL
        \Illuminate\Support\Facades\DB::statement('ALTER TABLE documents MODIFY deskripsi TEXT NOT NULL');
    }
};
