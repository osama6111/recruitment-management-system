<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRatingStatusTable extends Migration {

	public function up()
	{
		Schema::create('rating_status', function(Blueprint $table) {
			$table->id(); 
			$table->string('rating_status_name');
			$table->timestamps();
		});
	}

	public function down()
	{
		Schema::drop('rating_status');
	}
}