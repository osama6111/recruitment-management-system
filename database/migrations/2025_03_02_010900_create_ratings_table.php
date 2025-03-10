<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRatingsTable extends Migration {

	public function up()
	{
		Schema::create('ratings', function(Blueprint $table) {
			$table->id(); 
			$table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
			$table->integer('required_number');
			$table->integer('accepted');
			$table->integer('rejected');
			$table->integer('waiting');
			$table->timestamps();
		});
	}

	public function down()
	{
		Schema::drop('ratings');
	}
}