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
			$table->string(column: 'dop');
			$table->foreignId('gender_id')->constrained('genders')->onDelete('cascade');
			$table->string('phone_number');
			$table->string('nationality', 255)->collation('utf8mb4_unicode_ci');
			$table->string('postion')->collation('utf8mb4_unicode_ci');
			$table->string('number_of_transfer');
			$table->string('location')->collation('utf8mb4_unicode_ci');
			$table->decimal('current_salary');
			$table->decimal('asking_sallary');
			$table->foreignId('accommodation_id')->constrained('accommodations')->onDelete('cascade');
			$table->string('IBAN');
			$table->string('email');
			$table->string('outsource_reference');
			$table->foreignId('ads_gate_id')->constrained('ads_gates')->onDelete('cascade');
			$table->string('cv_file')->nullable();
			$table->string('profile_image')->nullable();
			$table->foreignId('user_id')->constrained('users')->onDelete('cascade');
			$table->timestamps();
		});
	}

	public function down()
	{
		Schema::drop('worker_details');
	}
}