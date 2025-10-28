<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAccommodationsTable extends Migration {

	public function up()
	{
		Schema::create('accommodations', function(Blueprint $table) {
			$table->id();
			$table->string('accommodation_name');
			$table->timestamps();

		});
	}

	public function down()
	{
		Schema::drop('accommodations');
	}
}