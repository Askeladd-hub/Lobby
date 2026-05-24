<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Update semua role 'operator' dan 'display' menjadi 'user'
        DB::table('users')
            ->whereIn('role', ['operator', 'display'])
            ->update(['role' => 'user']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No reverse needed - data update tidak bisa di-reverse
    }
};
