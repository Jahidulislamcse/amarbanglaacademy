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
        DB::table('courses')->update([
            'total_lectures' => 8,
            'total_hours' => 16,
        ]);

        // Keep only first 8 modules per course if modules exist
        $courseIds = DB::table('courses')->pluck('id');
        foreach ($courseIds as $courseId) {
            DB::table('modules')
                ->where('course_id', $courseId)
                ->where('order', '>', 8)
                ->delete();
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('courses')->update([
            'total_lectures' => 12,
            'total_hours' => 24,
        ]);
    }
};
