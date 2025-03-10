<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateResidenceStatusTable extends Migration {

	public function up()
	{
		Schema::create('residence_status', function(Blueprint $table) {
			$table->id();
			$table->string('residence_status_name');
			$table->timestamps();
		});
	}

	public function down()
	{
		Schema::drop('residence_status');
	}
}