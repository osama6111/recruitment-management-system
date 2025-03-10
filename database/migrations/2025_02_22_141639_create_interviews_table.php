<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInterviewsTable extends Migration {

	public function up()
	{
		Schema::create('interviews', function(Blueprint $table) {
			$table->id();
			$table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
			$table->string('date_day');
			$table->string('time_day');
			// $table->string('postion_id')->unsigned();
			$table->foreignId('location_id')->constrained('locations')->onDelete('cascade');
			$table->tinyInteger('interview_type');
			$table->tinyInteger('close_status')->default(0);

			$table->foreignId('interview_status_id')->constrained('interview_status')->onDelete('cascade');
			$table->timestamps();

		});
	}

	public function down()
	{
		Schema::drop('interviews');
	}
}