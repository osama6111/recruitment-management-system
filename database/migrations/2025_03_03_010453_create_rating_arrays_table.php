<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRatingArraysTable extends Migration {

	public function up()
	{
		Schema::create('rating_arrays', function(Blueprint $table) {
			$table->id(); 
			$table->foreignId('rating_id')->constrained('ratings')->onDelete('cascade');
			$table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
			$table->foreignId('interview_id')->constrained('interviews')->onDelete('cascade');
			$table->foreignId('worker_id')->constrained('workers')->onDelete('cascade');
			$table->foreignId('rating_status')->constrained('rating_status')->onDelete('cascade');
			$table->timestamps();
		});
	}

	public function down()
	{
		Schema::drop('rating_arrays');
	}
}