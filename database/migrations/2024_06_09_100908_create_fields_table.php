<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFieldsTable extends Migration {

	public function up()
	{
		Schema::create('fields', function(Blueprint $table) {
			$table->id();
			$table->string('field_name');
			$table->timestamps();

		});
	}

	public function down()
	{
		Schema::drop('fields');
	}
}