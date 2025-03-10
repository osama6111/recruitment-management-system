<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInterviewWorkersTable extends Migration {

	public function up()
	{
		Schema::create('interview_workers', function(Blueprint $table) {
			$table->id();
			$table->foreignId('interview_id')->constrained('interviews')->onDelete('cascade');
			$table->foreignId('worker_id')->constrained('workers')->onDelete('cascade');
			$table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
			$table->string('notes')->nullable();





			$table->timestamps();
		});
	}

	public function down()
	{
		Schema::drop('interview_workers');
	}
}