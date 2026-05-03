<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Fillable;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique(); // الرابط النظيف (ممنوع يتكرر)
            $table->text('description')->nullable(); // وصف اختياري
            $table->enum('section', ['groom', 'bride', 'client']);
            $table->string('images')->nullable();
            // $table->json('images')->nullable(); // صورة اختيارية
            // $table->enum('status', ['Online','Offline ']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
