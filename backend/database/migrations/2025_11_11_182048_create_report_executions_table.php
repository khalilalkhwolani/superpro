<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('report_executions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_id')->constrained('reports')->onDelete('cascade');
            $table->json('parameters')->nullable();
            $table->decimal('execution_time', 10, 2)->nullable();
            $table->unsignedInteger('rows_count')->nullable();
            $table->string('file_path', 255)->nullable();
            $table->foreignId('executed_by')->constrained('users')->onDelete('restrict');
            $table->timestamp('executed_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamps();

            $table->index('report_id');
            $table->index('executed_at');
            $table->comment('تنفيذات التقارير (Reports.tsx)');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('report_executions');
    }
};
