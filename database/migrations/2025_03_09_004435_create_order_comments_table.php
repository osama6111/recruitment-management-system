<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrderCommentsTable extends Migration {

	public function up()
	{
		Schema::create('order_comments', function(Blueprint $table) {
			$table->id();
			$table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
			$table->string('comment');
			$table->timestamps();
		});
	}

	public function down()
	{
		Schema::drop('order_comments');
	}
}