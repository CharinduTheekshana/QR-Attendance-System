<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->string('student_name')->nullable()->after('student_id');
            $table->string('lecture_title')->nullable()->after('lecture_id');
            $table->date('lecture_date')->nullable()->after('lecture_title');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropColumn(['student_name', 'lecture_title', 'lecture_date']);
        });
    }
};
