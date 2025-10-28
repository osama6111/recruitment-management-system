<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWorkerDetailsTable extends Migration {

	public function up()
	{
		Schema::create('worker_details', function(Blueprint $table) {
			$table->id();
			$table->foreignId('worker_id')->constrained('workers')->onDelete('cascade');
			$table->string(column: 'dop')->nullable();
			$table->foreignId('gender_id')->nullable()->constrained('genders')->onDelete('cascade');
			$table->string('phone_number')->nullable();
			$table->string('nationality', 255)->nullable()->collation('utf8mb4_unicode_ci');
			$table->foreignId('postion_id')->nullable()->constrained('postions');
			$table->string('number_of_transfer')->nullable();
			$table->string('location')->nullable()->collation('utf8mb4_unicode_ci');
			$table->decimal('current_salary')->nullable();
			$table->decimal('asking_sallary')->nullable();
			$table->string('accommodation')->nullable();
			$table->string('IBAN')->nullable();
			$table->string('email')->nullable();
			$table->string('outsource_reference')->nullable();
			$table->foreignId('ads_gate_id')->nullable()->constrained('ads_gates')->onDelete('cascade');
			$table->string('cv_file')->nullable();
			$table->string('profile_image')->nullable();
			$table->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade');

			$table->timestamps();
		});
	}

	public function down()
	{
		Schema::drop('worker_details');
	}
}