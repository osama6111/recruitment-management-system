<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInterviewStatusTable extends Migration {

	public function up()
	{
		Schema::create('interview_status', function(Blueprint $table) {
			$table->id();
			$table->string('interview_sataus_name');
			$table->timestamps();

		});
	}

	public function down()
	{
		Schema::drop('interview_status');
	}
}