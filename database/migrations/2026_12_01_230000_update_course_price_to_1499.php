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
        DB::table('courses')
            ->where('regular_price', 3000)
            ->update(['regular_price' => 1499]);

        DB::table('batches')
            ->where('regular_price', 3000)
            ->update(['regular_price' => 1499]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('courses')
            ->where('regular_price', 1499)
            ->update(['regular_price' => 3000]);

        DB::table('batches')
            ->where('regular_price', 1499)
            ->update(['regular_price' => 3000]);
    }
};
