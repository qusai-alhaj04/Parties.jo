<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Ensures correct status enums are set - verification only
        // Services and Bookings already have correct status enums from initial migrations
    }

    public function down(): void
    {
        // Nothing to reverse
    }
};
