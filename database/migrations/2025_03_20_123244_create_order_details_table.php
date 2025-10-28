<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrderDetailsTable extends Migration {

	public function up()
	{
		Schema::create('order_details', function(Blueprint $table) {
			$table->id();
			$table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
			$table->tinyInteger('order_qty');
			$table->string('nationalities');
			$table->string('postions');
			$table->string('hours_duty');
			$table->decimal('salary')->default('0.00');
			$table->decimal('order_salary_total')->default('0.00');
			$table->decimal('order_price_total')->default('0.00');


			$table->timestamps();
		});
	}

	public function down()
	{
		Schema::drop('order_details');
	}
}