<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePostionsTable extends Migration {

	public function up()
	{
		Schema::create('postions', function(Blueprint $table) {
			$table->id();
			$table->string('postion_name');
			$table->timestamps();
		});
	}

	public function down()
	{
		Schema::drop('postions');
	}
}