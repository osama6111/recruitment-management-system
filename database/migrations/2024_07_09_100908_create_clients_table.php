<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateClientsTable extends Migration {

	public function up()
	{
		Schema::create('clients', function(Blueprint $table) {
			$table->id();
			$table->string('client_name');
			$table->string('company');
			$table->string('phone_number');
			$table->string('field');
			$table->string('VAT_number');
			$table->string('CR_upoad');
			// $table->foreignId('user_id')->constrained();
			$table->timestamps();

		});
	}

	public function down()
	{
		Schema::drop('clients');
	}
}