<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->tinyInteger('key')->nullable();
            $table->timestamps();
        });
        Schema::create('setting_translations', function(Blueprint $table) {
            $table->id();
            $table->foreignId('setting_id')->nullable()->constrained()->nullOnDelete();
            $table->string('locale', 2)->index();
            $table->text('content'); // \App\Helpers\Constant::SETTING_KEYS
            $table->unique(['setting_id','locale']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('settings');
    }
}
