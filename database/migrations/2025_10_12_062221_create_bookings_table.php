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
       
         Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); 
            $table->string('customer_name', 255);
            $table->string('customer_email', 255);
            $table->date('booking_date')->index(); 
            $table->enum('booking_type', ['full','half','custom']);
            $table->enum('booking_slot', ['first','second'])->nullable(); 
            $table->dateTime('start_at')->index();
            $table->dateTime('end_at')->index();
            $table->timestamps();

            $table->index(['booking_date','start_at','end_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
