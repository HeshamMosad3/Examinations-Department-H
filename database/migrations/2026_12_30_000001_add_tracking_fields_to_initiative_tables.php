<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** حقول متابعة تنفيذ الدورات وحضور المرشحين والشهادات في لوحة المنسق */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('training_nominations', function (Blueprint $table) {
            $table->string('course_status', 20)->default('upcoming')->index()->after('status');
            $table->date('course_start_date')->nullable()->after('course_date');
            $table->date('course_end_date')->nullable()->after('course_start_date');
            $table->unsignedSmallInteger('total_days')->default(5)->after('course_end_date');
        });

        Schema::table('training_nominees', function (Blueprint $table) {
            $table->string('training_status', 20)->default('not_started')->index()->after('phone');
            $table->unsignedSmallInteger('attended_days')->default(0)->after('training_status');
            $table->unsignedSmallInteger('absent_days')->default(0)->after('attended_days');
            $table->date('certificate_issued_at')->nullable()->after('absent_days');
            $table->string('certificate_url')->nullable()->after('certificate_issued_at');
        });
    }

    public function down(): void
    {
        Schema::table('training_nominees', function (Blueprint $table) {
            $table->dropIndex(['training_status']);
            $table->dropColumn([
                'training_status',
                'attended_days',
                'absent_days',
                'certificate_issued_at',
                'certificate_url',
            ]);
        });

        Schema::table('training_nominations', function (Blueprint $table) {
            $table->dropIndex(['course_status']);
            $table->dropColumn([
                'course_status',
                'course_start_date',
                'course_end_date',
                'total_days',
            ]);
        });
    }
};
