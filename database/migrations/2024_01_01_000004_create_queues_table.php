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
        Schema::create('queues', function (Blueprint $table) {
            $table->id();
            $table->integer('queue_number');
            $table->string('guest_name');
            $table->foreignId('service_id')->constrained();
            $table->enum('status', ['waiting', 'called', 'served', 'skipped'])->default('waiting');
            $table->foreignId('operator_id')->nullable()->constrained('users')->onDelete('set null');
            $table->date('queue_date');
            $table->timestamps();

            $table->index('queue_date');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('queues');
    }
};
