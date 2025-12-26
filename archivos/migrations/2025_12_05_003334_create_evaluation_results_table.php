
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evaluation_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('evaluation_id')->constrained('evaluations')->onDelete('cascade');
            $table->foreignId('metric_id')->constrained('metrics')->onDelete('cascade');
            $table->integer('score');
            $table->timestamps();
            $table->unique(['evaluation_id', 'metric_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evaluation_results');
    }
};