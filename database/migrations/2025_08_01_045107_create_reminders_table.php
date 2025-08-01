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
        Schema::create('reminders', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained();
    $table->foreignId('medication_id')->constrained();
    $table->foreignId('prescription_item_id')->nullable()->constrained();
    $table->time('reminder_time');
    $table->string('frequency'); // daily, weekly, etc.
    $table->string('status')->default('active');
    $table->timestamp('next_reminder_at');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reminders');
    }
};
