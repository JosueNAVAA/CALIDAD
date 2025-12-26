<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->string('code', 10)->after('teacher_id')->nullable()->unique();
            $table->integer('duration_hours')->after('code')->default(0);
            $table->enum('status', ['draft', 'published', 'archived'])->after('duration_hours')->default('draft');
            $table->decimal('price', 8, 2)->after('status')->default(0.00); 
        });
    }

    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->dropColumn(['code', 'duration_hours', 'status', 'price']);
        });
    }
};