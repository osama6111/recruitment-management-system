<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrdersTable extends Migration {

	public function up()
	{
		Schema::create('orders', function(Blueprint $table) {
			$table->id();
			$table->foreignId('client_id')->constrained('clients')->onDelete('cascade');
			$table->string('client_nationality');
			$table->string('order_date');
			$table->foreignId('order_status_id')->constrained('order_status')->onDelete('cascade');
			$table->integer('interview_counter');
			$table->integer('worker_counter')->nullable();
			$table->integer('sharing_status')->default('0');
			$table->decimal('price_total')->default('0.00')->nullable();
			$table->decimal('payment_total')->default('0.00')->nullable();

			$table->string('order_transfer_file')->nullable();

			$table->timestamps();
		});
	}

	public function down()
	{
		Schema::drop('orders');
	}
}