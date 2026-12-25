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
            ->where('discount_price', 999)
            ->update(['discount_price' => 1499]);

        DB::table('batches')
            ->where('discount_price', 999)
            ->update(['discount_price' => 1499]);

        DB::table('batches')
            ->where('offer_label', 'like', '%ডিসেম্বরের%')
            ->update(['offer_label' => 'বিশেষ ডিসকাউন্ট']);

        DB::table('batches')
            ->where('discount_badge_text', 'like', '%ডিসেম্বর%')
            ->update(['discount_badge_text' => '৫০% বিশেষ ছাড়']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('courses')
            ->where('discount_price', 1499)
            ->update(['discount_price' => 999]);

        DB::table('batches')
            ->where('discount_price', 1499)
            ->update(['discount_price' => 999]);
    }
};
