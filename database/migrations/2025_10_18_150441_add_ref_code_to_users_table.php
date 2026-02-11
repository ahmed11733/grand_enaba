<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        // Step 1: Add both columns (nullable first)
        Schema::table('users', function (Blueprint $table) {
            $table->string('referral_code', 20)->nullable()->unique()->after('id');
            $table->foreignId('referred_by')->nullable()->after('referral_code')->constrained('users')->nullOnDelete();
        });

        // Step 2: Generate unique short referral codes for all existing users
        DB::table('users')->select('id')->orderBy('id')->chunk(100, function ($users) {
            foreach ($users as $user) {
                // Generate a short unique alphanumeric code
                $code = strtoupper(Str::random(8));

                // Ensure uniqueness
                while (DB::table('users')->where('referral_code', $code)->exists()) {
                    $code = strtoupper(Str::random(8));
                }

                DB::table('users')
                    ->where('id', $user->id)
                    ->update(['referral_code' => $code]);
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['referred_by']);
            $table->dropColumn(['referral_code', 'referred_by']);
        });
    }
};
