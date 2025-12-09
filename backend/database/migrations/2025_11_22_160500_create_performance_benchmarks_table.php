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
        // Main benchmark runs table
        Schema::create('performance_benchmark_runs', function (Blueprint $table) {
            $table->id();
            $table->string('suite_name');
            $table->string('suite_version')->default('1.0.0');
            $table->string('environment')->default('production');
            $table->json('suite_config')->nullable();
            $table->integer('total_benchmarks')->default(0);
            $table->integer('successful_benchmarks')->default(0);
            $table->integer('failed_benchmarks')->default(0);
            $table->decimal('execution_time_ms', 15, 2)->default(0);
            $table->decimal('overall_score', 5, 2)->nullable();
            $table->string('grade')->nullable();
            $table->json('system_info')->nullable();
            $table->timestamp('started_at');
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->index(['suite_name', 'environment']);
            $table->index(['created_at']);
            $table->index(['overall_score']);
        });

        // Individual benchmark results
        Schema::create('performance_benchmark_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('benchmark_run_id')->constrained('performance_benchmark_runs')->onDelete('cascade');
            $table->string('benchmark_name');
            $table->string('category')->default('general');
            $table->string('status')->default('completed'); // completed, failed, error
            $table->integer('iterations')->default(1);
            $table->integer('warmup_iterations')->default(0);
            $table->json('options')->nullable();

            // Performance metrics
            $table->decimal('avg_time_ms', 12, 2)->nullable();
            $table->decimal('min_time_ms', 12, 2)->nullable();
            $table->decimal('max_time_ms', 12, 2)->nullable();
            $table->decimal('median_time_ms', 12, 2)->nullable();
            $table->decimal('p95_time_ms', 12, 2)->nullable();
            $table->decimal('p99_time_ms', 12, 2)->nullable();
            $table->decimal('std_dev_time_ms', 12, 2)->nullable();

            // Resource usage
            $table->decimal('avg_memory_mb', 10, 2)->nullable();
            $table->decimal('peak_memory_mb', 10, 2)->nullable();
            $table->decimal('avg_queries', 10, 2)->nullable();
            $table->decimal('total_queries', 10, 2)->nullable();

            // Target validation
            $table->string('target_status')->default('unknown'); // good, warning, critical, unknown
            $table->decimal('target_value', 12, 2)->nullable();
            $table->decimal('warning_threshold', 12, 2)->nullable();
            $table->decimal('critical_threshold', 12, 2)->nullable();
            $table->text('validation_message')->nullable();

            // Error information
            $table->text('error_message')->nullable();
            $table->json('error_details')->nullable();

            // Detailed results
            $table->json('detailed_results')->nullable();
            $table->json('statistics')->nullable();

            $table->timestamp('executed_at');
            $table->timestamps();

            $table->index(['benchmark_run_id']);
            $table->index(['benchmark_name']);
            $table->index(['category']);
            $table->index(['status']);
            $table->index(['target_status']);
            $table->index(['avg_time_ms']);
            $table->index(['executed_at']);
        });

        // Benchmark comparisons table
        Schema::create('performance_benchmark_comparisons', function (Blueprint $table) {
            $table->id();
            $table->string('benchmark_name');
            $table->string('category')->default('general');
            $table->foreignId('current_run_id')->constrained('performance_benchmark_runs');
            $table->foreignId('baseline_run_id')->constrained('performance_benchmark_runs');

            // Comparison metrics
            $table->decimal('response_time_change_percent', 8, 2)->default(0);
            $table->decimal('memory_change_percent', 8, 2)->default(0);
            $table->decimal('query_count_change_percent', 8, 2)->default(0);

            $table->boolean('performance_improved')->default(false);
            $table->boolean('significant_change')->default(false);

            // Current values
            $table->decimal('current_avg_time_ms', 12, 2)->nullable();
            $table->decimal('current_memory_mb', 12, 2)->nullable();
            $table->decimal('current_queries', 10, 2)->nullable();

            // Baseline values
            $table->decimal('baseline_avg_time_ms', 12, 2)->nullable();
            $table->decimal('baseline_memory_mb', 12, 2)->nullable();
            $table->decimal('baseline_queries', 10, 2)->nullable();

            $table->json('comparison_details')->nullable();
            $table->timestamp('compared_at');
            $table->timestamps();

            $table->index(['benchmark_name']);
            $table->index(['category']);
            $table->index(['current_run_id']);
            $table->index(['baseline_run_id']);
            $table->index(['performance_improved']);
            $table->index(['significant_change']);
            $table->index(['compared_at']);
        });

        // Benchmark alerts table
        Schema::create('performance_benchmark_alerts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('benchmark_run_id')->constrained('performance_benchmark_runs')->onDelete('cascade');
            $table->string('alert_type'); // performance_degradation, target_violation, error_rate, etc.
            $table->string('severity')->default('info'); // info, warning, critical
            $table->string('benchmark_name')->nullable();
            $table->string('category')->nullable();
            $table->string('metric')->nullable(); // response_time, memory, queries, etc.
            $table->decimal('current_value', 12, 2)->nullable();
            $table->decimal('threshold_value', 12, 2)->nullable();
            $table->decimal('change_percent', 8, 2)->nullable();
            $table->text('message');
            $table->json('alert_data')->nullable();
            $table->boolean('acknowledged')->default(false);
            $table->timestamp('acknowledged_at')->nullable();
            $table->foreignId('acknowledged_by')->nullable()->constrained('users');
            $table->timestamp('alerted_at');
            $table->timestamps();

            $table->index(['benchmark_run_id']);
            $table->index(['alert_type']);
            $table->index(['severity']);
            $table->index(['acknowledged']);
            $table->index(['alerted_at']);
        });

        // Benchmark configuration snapshots
        Schema::create('performance_benchmark_configs', function (Blueprint $table) {
            $table->id();
            $table->string('config_name')->unique();
            $table->string('config_version')->default('1.0.0');
            $table->string('environment')->default('production');
            $table->json('targets_config');
            $table->json('thresholds_config');
            $table->json('suites_config');
            $table->json('schedules_config')->nullable();
            $table->json('alerting_config')->nullable();
            $table->json('reporting_config')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamp('activated_at');
            $table->timestamps();

            $table->index(['environment']);
            $table->index(['is_active']);
            $table->index(['activated_at']);
        });

        // Performance trends table for historical analysis
        Schema::create('performance_trends', function (Blueprint $table) {
            $table->id();
            $table->string('metric_name'); // response_time, memory_usage, query_count, etc.
            $table->string('benchmark_name');
            $table->string('category')->default('general');
            $table->string('environment')->default('production');
            $table->string('period')->default('daily'); // hourly, daily, weekly, monthly
            $table->decimal('avg_value', 12, 2)->nullable();
            $table->decimal('min_value', 12, 2)->nullable();
            $table->decimal('max_value', 12, 2)->nullable();
            $table->decimal('p95_value', 12, 2)->nullable();
            $table->integer('sample_count')->default(0);
            $table->decimal('trend_slope', 8, 4)->nullable(); // Rate of change
            $table->string('trend_direction')->nullable(); // improving, degrading, stable
            $table->json('data_points')->nullable();
            $table->timestamp('period_start');
            $table->timestamp('period_end');
            $table->timestamps();

            $table->index(['metric_name', 'benchmark_name']);
            $table->index(['category']);
            $table->index(['environment']);
            $table->index(['period']);
            $table->index(['period_start', 'period_end']);
            $table->index(['trend_direction']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('performance_trends');
        Schema::dropIfExists('performance_benchmark_configs');
        Schema::dropIfExists('performance_benchmark_alerts');
        Schema::dropIfExists('performance_benchmark_comparisons');
        Schema::dropIfExists('performance_benchmark_results');
        Schema::dropIfExists('performance_benchmark_runs');
    }
};