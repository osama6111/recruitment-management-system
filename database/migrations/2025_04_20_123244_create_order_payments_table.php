<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrderPaymentsTable extends Migration {

	public function up()
	{
		Schema::create('order_payments', function(Blueprint $table) {
			$table->id();
			$table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
			$table->foreignId('client_id')->constrained('clients')->onDelete('cascade');
			$table->decimal('price')->default(0.00);
			$table->tinyInteger('pay_type');
			$table->string('pay_date');
			$table->string('payment_receipt_file');

			$table->timestamps();
		});
	}

	public function down()
	{
		Schema::drop('order_payments');
	}
}