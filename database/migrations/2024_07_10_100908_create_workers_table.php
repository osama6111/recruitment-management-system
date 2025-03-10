<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWorkersTable extends Migration {

	public function up()
	{
		Schema::create('workers', function(Blueprint $table) {
			$table->id();
			$table->string('worker_name');
			$table->string('residence_num');
			$table->string('residence_date');
			$table->foreignId('residence_status_id')->constrained('residence_status')->onDelete('cascade');
			$table ->tinyInteger('worker_status')->default('1');
			$table->timestamps();
		});
	}

	public function down()
	{
		Schema::drop('workers');
	}
}