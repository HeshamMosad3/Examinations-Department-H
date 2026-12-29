<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** مبادرة التدريب للجميع: ترشيحات الجهات + المرشحين + طلبات عروض الأسعار */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('training_nominations', function (Blueprint $table) {
            $table->id();
            $table->string('entity_name');
            $table->string('coordinator_name');
            $table->string('email');
            $table->string('phone', 20);
            $table->string('logo_path'); // على القرص الخاص (storage/app/private)
            $table->string('course_slug');
            $table->string('course_title');
            $table->string('course_date')->nullable();
            $table->string('entry_method', 10); // file | manual
            $table->string('status', 20)->default('new')->index();
            $table->timestamps();
        });

        Schema::create('training_nominees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('training_nomination_id')->constrained()->cascadeOnDelete();
            $table->string('first_name');
            $table->string('father_name');
            $table->string('grandfather_name');
            $table->string('last_name');
            $table->string('national_id', 20);
            $table->string('nationality', 60);
            $table->string('email');
            $table->string('phone', 20);
            $table->timestamps();
        });

        Schema::create('quote_requests', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('job_title');
            $table->string('company');
            $table->string('field');
            $table->string('phone', 20);
            $table->unsignedInteger('trainees_count');
            $table->string('course_slug');
            $table->string('course_title');
            $table->date('expected_date')->nullable();
            $table->string('method', 20);
            $table->string('city', 60)->nullable();
            $table->text('notes')->nullable();
            $table->string('status', 20)->default('new')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quote_requests');
        Schema::dropIfExists('training_nominees');
        Schema::dropIfExists('training_nominations');
    }
};
