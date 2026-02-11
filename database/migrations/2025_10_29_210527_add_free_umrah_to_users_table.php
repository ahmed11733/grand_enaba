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
        Schema::table('users', function (Blueprint $table) {
            // Add free_umrah column after mobile_language
            // 1 => Has not taken the free Umrah yet
            // 2 => Has taken the free Umrah
            $table->tinyInteger('free_umrah')
                ->default(1)
                ->after('mobile_language')
                ->comment('1 => Has not taken the free Umrah yet, 2 => Has taken the free Umrah, 3 => Has performed the free Umrah');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('free_umrah');
        });
    }
};
