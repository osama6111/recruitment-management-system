<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRejectionArrayTable extends Migration {

	public function up()
	{
		Schema::create('rejection_array', function(Blueprint $table) {
			$table->id();
			$table->foreignId('rejection_id')->constrained('rejections')->onDelete('cascade');
			$table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
			$table->foreignId('interview_id')->constrained('interviews')->onDelete('cascade');
			$table->foreignId('worker_id')->constrained('workers')->onDelete('cascade');
			$table->timestamps();
		});
	}

	public function down()
	{
		Schema::drop('rejection_array');
	}
}