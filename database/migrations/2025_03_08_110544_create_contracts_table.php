<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateContractsTable extends Migration {

	public function up()
	{
		Schema::create('contracts', function(Blueprint $table) {
			$table->id();
			$table->foreignId('rating_id')->constrained('ratings')->onDelete('cascade');
			$table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
			$table->foreignId('interview_id')->constrained('interviews')->onDelete('cascade');
			$table->foreignId('worker_id')->constrained('workers')->onDelete('cascade');
			$table->string('contract_date');
			$table->string('contract_end');
			$table->decimal('contract_salary')->default('0.00');
			$table->integer('c_year');
			$table->integer('c_month');
			$table->integer('c_day');
			$table->tinyInteger('contract_status')->default('0');
			$table->timestamps();
		});
	}

	public function down()
	{
		Schema::drop('contracts');
	}
}