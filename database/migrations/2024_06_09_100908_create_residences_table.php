<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateResidencesTable extends Migration {

	public function up()
	{
		Schema::create('residences', function(Blueprint $table) {
			$table->id();
			$table->string('residence_name');
			$table->timestamps();

		});
	}

	public function down()
	{
		Schema::drop('residences');
	}
}