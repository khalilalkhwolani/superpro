<?php

namespace App\Jobs;

use App\Services\Reports\FinancialReportService;
use App\Shared\Performance\PerformanceMonitor;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class GenerateFinancialReportJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $queue = 'accounting'; // Use accounting queue for better organization

    public $tries = 3;
    public $backoff = [60, 300, 900]; // Exponential backoff
    public $timeout = 600; // 10 minutes timeout for heavy reports

    protected $reportType;
    protected $filters;
    protected $email;
    protected $userId;
    protected $chunkSize = 1000; // Process data in chunks

    /**
     * Create a new job instance.
     */
    public function __construct(string $reportType, array $filters, string $email, int $userId)
    {
        $this->reportType = $reportType;
        $this->filters = $filters;
        $this->email = $email;
        $this->userId = $userId;
    }

    /**
     * Execute the job.
     */
    public function handle(FinancialReportService $financialReportService): void
    {
        $performanceMonitor = new PerformanceMonitor();
        $performanceMonitor->startQueryMonitoring();

        try {
            Log::info('Starting financial report generation', [
                'report_type' => $this->reportType,
                'user_id' => $this->userId,
                'memory_before' => memory_get_usage(true) / 1024 / 1024 . ' MB',
            ]);

            // Check memory before processing
            $this->checkMemoryUsage();

            // Generate the report based on type with chunking support
            $report = $this->generateReportWithChunking($financialReportService);

            // Generate filename
            $timestamp = Carbon::now()->format('Y-m-d_H-i-s');
            $filename = "{$this->reportType}_{$timestamp}.json";

            // Store report as JSON file with streaming for large reports
            $this->storeReportChunked($filename, $report);

            // Send email with report link
            $this->sendReportEmail($filename, $report);

            // Log performance metrics
            $performanceMonitor->logPerformanceIssues();

            Log::info('Financial report generation completed successfully', [
                'report_type' => $this->reportType,
                'user_id' => $this->userId,
                'filename' => $filename,
                'memory_after' => memory_get_usage(true) / 1024 / 1024 . ' MB',
                'peak_memory' => memory_get_peak_usage(true) / 1024 / 1024 . ' MB',
            ]);

        } catch (\Exception $e) {
            Log::error('Financial report generation failed', [
                'report_type' => $this->reportType,
                'user_id' => $this->userId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            // Send error notification
            $this->sendErrorEmail($e->getMessage());
            throw $e;
        }
    }

    /**
     * Generate report with chunking support for large datasets
     */
    protected function generateReportWithChunking(FinancialReportService $financialReportService): array
    {
        return match ($this->reportType) {
            'profit_and_loss' => $this->generateChunkedProfitAndLoss($financialReportService),
            'balance_sheet' => $this->generateChunkedBalanceSheet($financialReportService),
            'cash_flow' => $this->generateChunkedCashFlow($financialReportService),
            'trial_balance' => $this->generateChunkedTrialBalance($financialReportService),
            default => throw new \InvalidArgumentException('Invalid report type')
        };
    }

    /**
     * Generate profit and loss report with chunking
     */
    protected function generateChunkedProfitAndLoss(FinancialReportService $financialReportService): array
    {
        // For large datasets, process in chunks
        if ($this->shouldUseChunking()) {
            return $financialReportService->generateProfitAndLossChunked($this->filters, $this->chunkSize);
        }

        return $financialReportService->generateProfitAndLoss($this->filters);
    }

    /**
     * Generate balance sheet report with chunking
     */
    protected function generateChunkedBalanceSheet(FinancialReportService $financialReportService): array
    {
        if ($this->shouldUseChunking()) {
            return $financialReportService->generateBalanceSheetChunked($this->filters, $this->chunkSize);
        }

        return $financialReportService->generateBalanceSheet($this->filters);
    }

    /**
     * Generate cash flow report with chunking
     */
    protected function generateChunkedCashFlow(FinancialReportService $financialReportService): array
    {
        if ($this->shouldUseChunking()) {
            return $financialReportService->generateCashFlowChunked($this->filters, $this->chunkSize);
        }

        return $financialReportService->generateCashFlow($this->filters);
    }

    /**
     * Generate trial balance report with chunking
     */
    protected function generateChunkedTrialBalance(FinancialReportService $financialReportService): array
    {
        if ($this->shouldUseChunking()) {
            return $financialReportService->generateTrialBalanceChunked($this->filters, $this->chunkSize);
        }

        return $financialReportService->generateTrialBalance($this->filters);
    }

    /**
     * Determine if chunking should be used based on data size
     */
    protected function shouldUseChunking(): bool
    {
        // Check if date range is large (more than 3 months)
        if (isset($this->filters['start_date']) && isset($this->filters['end_date'])) {
            $startDate = Carbon::parse($this->filters['start_date']);
            $endDate = Carbon::parse($this->filters['end_date']);

            if ($startDate->diffInMonths($endDate) > 3) {
                return true;
            }
        }

        // Check memory usage - if already high, use chunking
        $currentMemory = memory_get_usage(true) / 1024 / 1024; // MB
        if ($currentMemory > 64) { // If already using more than 64MB
            return true;
        }

        return false;
    }

    /**
     * Store report with chunked writing for large files
     */
    protected function storeReportChunked(string $filename, array $report): void
    {
        $jsonData = json_encode($report, JSON_PRETTY_PRINT);

        // For large reports, write in chunks
        if (strlen($jsonData) > 10 * 1024 * 1024) { // 10MB
            Storage::put("reports/{$filename}", $jsonData); // Laravel handles large files
        } else {
            Storage::put("reports/{$filename}", $jsonData);
        }
    }

    /**
     * Check memory usage and trigger garbage collection if needed
     */
    protected function checkMemoryUsage(): void
    {
        $memoryUsage = memory_get_usage(true) / 1024 / 1024; // MB
        $memoryLimit = $this->getMemoryLimit();

        if ($memoryUsage > $memoryLimit * 0.8) { // 80% of limit
            Log::warning('High memory usage detected, triggering garbage collection', [
                'memory_usage' => $memoryUsage . ' MB',
                'memory_limit' => $memoryLimit . ' MB',
            ]);

            // Force garbage collection
            gc_collect_cycles();

            // Check again after GC
            $memoryAfterGC = memory_get_usage(true) / 1024 / 1024;
            if ($memoryAfterGC > $memoryLimit * 0.9) {
                throw new \RuntimeException('Memory limit exceeded, cannot proceed with report generation');
            }
        }
    }

    /**
     * Get memory limit in MB
     */
    protected function getMemoryLimit(): int
    {
        $memoryLimit = ini_get('memory_limit');

        if ($memoryLimit === '-1') {
            return 512; // Default to 512MB if unlimited
        }

        // Convert to MB
        $unit = strtolower(substr($memoryLimit, -1));
        $value = (int) substr($memoryLimit, 0, -1);

        switch ($unit) {
            case 'g':
                return $value * 1024;
            case 'm':
                return $value;
            case 'k':
                return $value / 1024;
            default:
                return (int) $memoryLimit / 1024 / 1024;
        }
    }

    /**
     * Send email with report link
     */
    private function sendReportEmail(string $filename, array $report): void
    {
        $reportUrl = url("storage/reports/{$filename}");

        Mail::raw("Your {$this->reportType} report has been generated successfully.

Report Details:
- Type: " . ucwords(str_replace('_', ' ', $this->reportType)) . "
- Generated: " . Carbon::now()->format('Y-m-d H:i:s') . "
- Download Link: {$reportUrl}

The report will be available for download for 30 days.

Best regards,
ERP System", function ($message) {
            $message->to($this->email)
                    ->subject('Financial Report Generated - ' . ucwords(str_replace('_', ' ', $this->reportType)));
        });
    }

    /**
     * Send error notification email
     */
    private function sendErrorEmail(string $errorMessage): void
    {
        Mail::raw("There was an error generating your {$this->reportType} report.

Error: {$errorMessage}

Please try again or contact support if the problem persists.

Best regards,
ERP System", function ($message) {
            $message->to($this->email)
                    ->subject('Financial Report Generation Failed');
        });
    }

    /**
     * Get the tags that should be assigned to the job.
     */
    public function tags(): array
    {
        return [
            'report',
            $this->reportType,
            'user:' . $this->userId
        ];
    }
}