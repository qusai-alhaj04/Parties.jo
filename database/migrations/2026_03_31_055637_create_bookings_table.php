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

            //  علاقة الحجز بالمستخدم والخدمة
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete(); // العريس اللي عمل الحجز
            $table->foreignId('service_id')->constrained('services')->cascadeOnDelete(); //   الخدمة المحجوزة
           
            //  تفاصيل الحجز 
            $table->date('booking_date'); // تاريخ الحجز
            $table->time('booking_time')->nullable();
            $table->decimal('total_price', 8, 2)->nullable(); // السعر المتفق عليه (عشان لو تغير سعر الخدمة لقدام، هاد الحجز يضل بسعره القديم)
            $table->text('notes')->nullable(); // ملاحظات من اليوزر
            
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending'); //  حالة الحجز
            $table->integer('guest_count')->nullable(); // عدد المعازيم المتوقع
            $table->enum('payment_status', ['unpaid', 'deposit_paid', 'fully_paid'])->default('unpaid'); // حالة الدفع
            $table->text('rejection_reason')->nullable(); // سبب الرفض (لو تم رفض الحجز)    

            $table->timestamps();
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
