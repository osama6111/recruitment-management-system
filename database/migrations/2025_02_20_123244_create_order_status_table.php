<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrderStatusTable extends Migration {

	public function up()
	{
		Schema::create('order_status', function(Blueprint $table) {
			$table->id();
			$table->string('status_name');
			$table->string('spinners');
			$table->timestamps();
		});
	}

	public function down()
	{
		Schema::drop('order_status');
	}
}