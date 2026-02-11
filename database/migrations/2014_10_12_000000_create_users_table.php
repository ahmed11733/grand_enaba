<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->tinyInteger('account_type')->default(\App\Helpers\Constant::ACCOUNT_TYPE['User'])
                ->comment('User 1 , Agent 2 , Admin 3');
            $table->string('name')->nullable();
            $table->string('email')->unique()->nullable();
            $table->string('password')->nullable();
            $table->string('country_code', 6);
            $table->string('phone')->unique();
            $table->date('date_of_birth')->nullable();
            $table->double('latitude')->nullable();
            $table->double('longitude')->nullable();
            $table->integer('notifications_count')->default(0);
            $table->integer('replacements_count')->default(0);
            $table->double('distance')->default(0);
            $table->tinyInteger('verified')->default(\App\Helpers\Constant::USER_VERIFIED['Not verified'])
                ->comment('Verified => 1 , Not verified => 2');
            $table->tinyInteger('status')->default(\App\Helpers\Constant::STATUS['Active'])
                ->comment('Active => 1 , Not Active => 2');
            $table->integer('rate_count')->nullable();
            $table->float('avg_rate')->nullable();
            $table->float('wallet')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('users');
    }
}
