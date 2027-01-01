<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('live_meetings', function (Blueprint $table) {
            if (!Schema::hasColumn('live_meetings', 'is_public_recording')) {
                $table->boolean('is_public_recording')->default(false)->after('has_recording');
            }
        });
    }

    public function down(): void
    {
        Schema::table('live_meetings', function (Blueprint $table) {
            if (Schema::hasColumn('live_meetings', 'is_public_recording')) {
                $table->dropColumn('is_public_recording');
            }
        });
    }
};
