<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWalletHistoriesTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('wallet_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agent_id')->nullable()->constrained('users')
                ->where('account_type' , \App\Helpers\Constant::ACCOUNT_TYPE['Agent'])
                ->onDelete('cascade');
            $table->timestamps();
        });

        Schema::create('wallet_history_translations', function(Blueprint $table) {
            $table->id();
            $table->foreignId('wallet_history_id')->nullable()->constrained()->nullOnDelete();
            $table->string('locale', 2)->index();
            $table->string('text');
            $table->unique(['wallet_history_id','locale']);
        });

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('wallet_histories');
    }
}
