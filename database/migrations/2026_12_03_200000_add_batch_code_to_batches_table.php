<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('batches', function (Blueprint $table) {
            if (!Schema::hasColumn('batches', 'batch_code')) {
                $table->string('batch_code', 40)->nullable()->unique()->after('batch_number');
            }
        });

        // Backfill batch_code for existing batches
        $batches = DB::table('batches')->orderBy('id')->get();
        foreach ($batches as $batch) {
            if (!empty($batch->batch_code)) {
                continue;
            }
            $base = 'ABA-B' . ($batch->batch_number ?: $batch->id);
            $code = $base;
            $suffix = 2;
            while (DB::table('batches')->where('batch_code', $code)->where('id', '!=', $batch->id)->exists()) {
                $code = $base . '-' . $suffix;
                $suffix++;
            }
            DB::table('batches')->where('id', $batch->id)->update(['batch_code' => $code]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('batches', function (Blueprint $table) {
            if (Schema::hasColumn('batches', 'batch_code')) {
                $table->dropUnique(['batch_code']);
                $table->dropColumn('batch_code');
            }
        });
    }
};
