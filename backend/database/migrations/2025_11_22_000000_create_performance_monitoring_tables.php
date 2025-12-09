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
        // Performance metrics table
        Schema::create('performance_metrics', function (Blueprint $table) {
            $table->id();
            $table->string('operation');
            $table->decimal('duration', 10, 2); // milliseconds
            $table->unsignedBigInteger('memory_used'); // bytes
            $table->unsignedBigInteger('memory_peak'); // bytes
            $table->unsignedInteger('db_queries');
            $table->json('cache_stats')->nullable();
            $table->json('server_load')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamp('created_at');
            $table->timestamp('updated_at');

            $table->index(['operation', 'created_at']);
            $table->index('created_at');
        });

        // Performance alerts table
        Schema::create('performance_alerts', function (Blueprint $table) {
            $table->id();
            $table->string('type'); // response_time, memory_usage, db_queries, etc.
            $table->enum('severity', ['low', 'medium', 'high', 'critical']);
            $table->string('operation');
            $table->text('message');
            $table->decimal('threshold', 15, 2)->nullable();
            $table->decimal('actual_value', 15, 2)->nullable();
            $table->json('metrics')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamp('created_at');
            $table->timestamp('updated_at');

            $table->index(['type', 'severity']);
            $table->index(['operation', 'created_at']);
            $table->index('resolved_at');
        });

        // Performance reports table
        Schema::create('performance_reports', function (Blueprint $table) {
            $table->id();
            $table->string('period'); // '1 hour', '24 hours', etc.
            $table->json('summary');
            $table->json('recommendations')->nullable();
            $table->unsignedInteger('alerts_count');
            $table->timestamp('created_at');
            $table->timestamp('updated_at');

            $table->index('period');
            $table->index('created_at');
        });

        // Load test results table
        Schema::create('load_test_results', function (Blueprint $table) {
            $table->id();
            $table->string('test_name');
            $table->string('test_type'); // load, stress, endurance, scalability
            $table->integer('concurrent_users');
            $table->integer('total_requests');
            $table->decimal('requests_per_second', 8, 2);
            $table->decimal('avg_response_time', 8, 2);
            $table->decimal('p95_response_time', 8, 2);
            $table->decimal('p99_response_time', 8, 2);
            $table->decimal('error_rate', 5, 2);
            $table->unsignedBigInteger('memory_used');
            $table->unsignedBigInteger('memory_peak');
            $table->json('detailed_metrics')->nullable();
            $table->timestamp('test_duration');
            $table->timestamp('created_at');
            $table->timestamp('updated_at');

            $table->index(['test_type', 'created_at']);
            $table->index('test_name');
        });

        // Performance baselines table
        Schema::create('performance_baselines', function (Blueprint $table) {
            $table->id();
            $table->string('metric_name');
            $table->string('operation')->nullable();
            $table->decimal('baseline_value', 15, 2);
            $table->decimal('warning_threshold', 15, 2);
            $table->decimal('critical_threshold', 15, 2);
            $table->string('unit'); // ms, bytes, %, etc.
            $table->timestamp('established_at');
            $table->timestamp('last_updated');
            $table->timestamp('created_at');
            $table->timestamp('updated_at');

            $table->unique(['metric_name', 'operation']);
            $table->index('metric_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('performance_baselines');
        Schema::dropIfExists('load_test_results');
        Schema::dropIfExists('performance_reports');
        Schema::dropIfExists('performance_alerts');
        Schema::dropIfExists('performance_metrics');
    }
};