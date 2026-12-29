<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** ملف Excel بتاع المرشحين ممكن ييجي من غير الجنسية */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('training_nominees', fn (Blueprint $table) => $table->string('nationality', 60)->nullable()->change());
    }

    public function down(): void
    {
        DB::table('training_nominees')->whereNull('nationality')->update(['nationality' => '']);
        Schema::table('training_nominees', fn (Blueprint $table) => $table->string('nationality', 60)->nullable(false)->change());
    }
};
