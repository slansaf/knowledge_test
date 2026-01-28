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
        Schema::table('students', function (Blueprint $table) {
            $table->integer('score')->nullable()->after('class');
            $table->timestamp('completed_at')->nullable()->after('score');
            $table->unique(['first_name', 'last_name', 'class']); // Уникальность по ФИО и классу
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn(['score', 'completed_at']);
            $table->dropUnique(['first_name', 'last_name', 'class']);
        });
    }
};
