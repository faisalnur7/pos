<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePaymentWithCashChequesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('payment_with_cash_cheques', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('payment_id');
            $table->double('cash_amount');
            $table->double('cheque_amount');
            $table->string('cheque_no');
            $table->string('bank_name');
            $table->string('branch_name');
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
        Schema::dropIfExists('payment_with_cash_cheques');
    }
}
