<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrderCompletionsTable extends Migration {

	public function up()
	{
		Schema::create('order_completions', function(Blueprint $table) {
			$table->id();
			$table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
			$table->date('completion_date');
			$table->decimal('total_paid');
			$table->timestamps();
		});
	}

	public function down()
	{
		Schema::drop('order_completions');
	}
}