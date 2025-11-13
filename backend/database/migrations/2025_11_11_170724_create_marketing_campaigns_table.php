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
        Schema::create('marketing_campaigns', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->text('description')->nullable();
            $table->enum('campaign_type', ['email', 'sms', 'push_notification', 'discount']);
            $table->datetime('start_date');
            $table->datetime('end_date');
            $table->foreignId('target_segment_id')->nullable()->constrained('customer_segments')->onDelete('set null');
            $table->decimal('budget', 15, 2)->nullable();
            $table->enum('status', ['draft', 'active', 'completed', 'cancelled'])->default('draft');
            $table->foreignId('created_by')->constrained('users')->onDelete('restrict');
            $table->timestamps();

            $table->index(['start_date', 'end_date']);
            $table->index('status');
            $table->comment('الحملات التسويقية (MarketingCampaigns.tsx)');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('marketing_campaigns');
    }
};
