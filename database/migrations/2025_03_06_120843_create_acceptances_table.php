<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAcceptancesTable extends Migration {

	public function up()
	{
		Schema::create('acceptances', function(Blueprint $table) {
			$table->id();
			$table->foreignId('rating_id')->constrained('ratings')->onDelete('cascade');
			$table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
			$table->integer('acceptance_count');
			$table->timestamps();
		});
	}

	public function down()
	{
		Schema::drop('acceptances');
	}
}