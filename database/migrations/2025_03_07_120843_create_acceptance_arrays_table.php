<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAcceptanceArraysTable extends Migration {

	public function up()
	{
		Schema::create('acceptance_arrays', function(Blueprint $table) {
			$table->id();
			$table->foreignId('acceptance_id')->constrained('acceptances')->onDelete('cascade');
			$table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
			$table->foreignId('interview_id')->constrained('interviews')->onDelete('cascade');
			$table->foreignId('worker_id')->constrained('workers')->onDelete('cascade');
			$table->timestamps();
		});
	}

	public function down()
	{
		Schema::drop('acceptance_arrays');
	}
}