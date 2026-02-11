<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReplacementsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('replacements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('agent_id')->nullable()->constrained('users')->nullOnDelete();
            $table->tinyInteger('status')->default(\App\Helpers\Constant::REPLACEMENT_STATUS['Pending'])
                ->comment('Pending => 1, Rejected => 2, Started => 3, Finished => 4, Cancelled => 5 , Coming => 6 , Accepted => 7');

            $table->string('name');
            $table->date('date')->nullable();
            $table->float('price')->nullable();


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
        Schema::dropIfExists('replacements');
    }
}
