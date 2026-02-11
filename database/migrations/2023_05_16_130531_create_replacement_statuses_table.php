<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReplacementStatusesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('replacement_statuses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('replacement_id')->nullable()->constrained('replacements')->nullOnDelete();
            $table->tinyInteger('status')->default(\App\Helpers\Constant::REPLACEMENT_STATUS['Pending'])
                ->comment('Pending => 1, Rejected => 2, Started => 3, Finished => 4, Cancelled => 5 , Coming => 6 , Accepted => 7');
            $table->foreignId('action_by')->nullable()->references('id')->on('users')->nullOnDelete();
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
        Schema::dropIfExists('replacement_statuses');
    }
}
