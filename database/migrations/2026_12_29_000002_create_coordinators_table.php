<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** حسابات بوابة المنسقين (مبادرة التدريب للجميع) — منفصلة عن المتدربين والأدمن */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('coordinators', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password')->nullable(); // فاضية لحد ما المنسق ينشئ كلمة المرور من الرابط
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('coordinator_password_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coordinator_password_tokens');
        Schema::dropIfExists('coordinators');
    }
};
