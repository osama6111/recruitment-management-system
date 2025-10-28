<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrderRejectionsTable extends Migration {

	public function up()
	{
		Schema::create('order_rejections', function(Blueprint $table) {
			$table->id();
			$table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
			$table->date('rejection_date');
			$table->string('rejection_reason');
			$table->string('iban_number');
			$table->string('bank_name');
			$table->string('rejection_file');
			$table->timestamps();
		});
	}

	public function down()
	{
		Schema::drop('order_rejections');
	}
}