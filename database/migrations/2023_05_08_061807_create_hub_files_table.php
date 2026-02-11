<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHubFilesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hub_files', function (Blueprint $table) {
            $table->id();
            $table->morphs('morphable');
            $table->string('path')->nullable();
            $table->string('bucket_name')->index();
            $table->string('extension')->nullable();
            $table->integer('size')->nullable();
            $table->string('original_name')->nullable();
            $table->string('getMimeType')->nullable();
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
        Schema::dropIfExists('hub_files');
    }
}
