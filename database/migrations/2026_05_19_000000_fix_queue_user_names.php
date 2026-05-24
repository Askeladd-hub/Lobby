<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Update queue entries where user_id exists but guest_name starts with "Tamu"
        DB::statement("
            UPDATE queues q
            JOIN users u ON q.user_id = u.id
            SET q.guest_name = u.name
            WHERE q.user_id IS NOT NULL 
            AND (q.guest_name LIKE 'Tamu %' OR q.guest_name IS NULL)
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // This migration is one-way - no rollback needed
    }
};
