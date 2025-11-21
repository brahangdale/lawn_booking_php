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
        Schema::create('lawn_bookings', function (Blueprint $table) {
            $table->id();
            $table->date('entry_date');
            $table->string('customer_name', 255);
            $table->string('contact_number', 10)->nullable();
            $table->string('program_name', 255);
            $table->date('program_start_date');
            $table->date('program_end_date');
            $table->decimal('booking_rate');
            $table->decimal('advance_amount');
            $table->decimal('pending_amount');
            $table->text('provide_items');
            $table->text('address');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lawn_bookings');
    }
};
