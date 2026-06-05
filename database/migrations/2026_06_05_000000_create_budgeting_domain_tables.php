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
        Schema::create('allocation_templates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->uuid('sync_id')->nullable()->unique();
            $table->string('name');
            $table->string('slug');
            $table->text('description')->nullable();
            $table->boolean('is_default')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamp('synced_at')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'slug']);
            $table->index(['user_id', 'is_active']);
        });

        Schema::create('allocation_template_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('allocation_template_id')->constrained()->cascadeOnDelete();
            $table->uuid('sync_id')->nullable()->unique();
            $table->string('name');
            $table->enum('bucket_type', ['spending', 'saving', 'debt', 'giving', 'income_buffer', 'custom'])->default('spending');
            $table->decimal('percentage', 5, 2);
            $table->string('color')->nullable();
            $table->string('icon')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_rollover_enabled')->default(false);
            $table->timestamp('synced_at')->nullable();
            $table->timestamps();

            $table->index(['allocation_template_id', 'sort_order']);
        });

        Schema::create('budget_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('active_allocation_template_id')->nullable()->constrained('allocation_templates')->nullOnDelete();
            $table->uuid('sync_id')->nullable()->unique();
            $table->string('currency_code', 3)->default('PHP');
            $table->enum('budget_method', ['template', 'custom', 'zero_based', 'envelope'])->default('template');
            $table->unsignedTinyInteger('payday_day')->nullable();
            $table->unsignedTinyInteger('starts_on_day')->default(1);
            $table->string('timezone')->default('Asia/Manila');
            $table->json('preferences')->nullable();
            $table->timestamp('synced_at')->nullable();
            $table->timestamps();

            $table->unique('user_id');
        });

        Schema::create('budget_periods', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('allocation_template_id')->nullable()->constrained()->nullOnDelete();
            $table->uuid('sync_id')->nullable()->unique();
            $table->string('name');
            $table->date('starts_on');
            $table->date('ends_on');
            $table->decimal('active_income_amount', 15, 2)->default(0);
            $table->string('currency_code', 3)->default('PHP');
            $table->enum('status', ['draft', 'active', 'closed', 'archived'])->default('draft');
            $table->timestamp('closed_at')->nullable();
            $table->timestamp('synced_at')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'starts_on', 'ends_on']);
            $table->index(['user_id', 'status']);
        });

        Schema::create('budget_buckets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('budget_period_id')->constrained()->cascadeOnDelete();
            $table->foreignId('allocation_template_item_id')->nullable()->constrained()->nullOnDelete();
            $table->uuid('sync_id')->nullable()->unique();
            $table->string('name');
            $table->enum('bucket_type', ['spending', 'saving', 'debt', 'giving', 'income_buffer', 'custom'])->default('spending');
            $table->decimal('percentage', 5, 2);
            $table->decimal('budgeted_amount', 15, 2)->default(0);
            $table->string('color')->nullable();
            $table->string('icon')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamp('synced_at')->nullable();
            $table->timestamps();

            $table->index(['budget_period_id', 'sort_order']);
        });

        Schema::create('budget_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('parent_id')->nullable()->constrained('budget_categories')->nullOnDelete();
            $table->uuid('sync_id')->nullable()->unique();
            $table->string('name');
            $table->enum('bucket_type', ['spending', 'saving', 'debt', 'giving', 'income_buffer', 'custom'])->default('spending');
            $table->string('color')->nullable();
            $table->string('icon')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamp('synced_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'bucket_type', 'is_active']);
        });

        Schema::create('financial_accounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->uuid('sync_id')->nullable()->unique();
            $table->string('name');
            $table->string('institution_name')->nullable();
            $table->enum('account_type', ['cash', 'bank', 'ewallet', 'credit_card', 'loan', 'investment', 'other'])->default('bank');
            $table->decimal('current_balance', 15, 2)->default(0);
            $table->decimal('credit_limit', 15, 2)->nullable();
            $table->unsignedTinyInteger('billing_day')->nullable();
            $table->unsignedTinyInteger('due_day')->nullable();
            $table->string('currency_code', 3)->default('PHP');
            $table->boolean('is_active')->default(true);
            $table->json('meta')->nullable();
            $table->timestamp('synced_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'account_type', 'is_active']);
        });

        Schema::create('account_snapshots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('financial_account_id')->constrained()->cascadeOnDelete();
            $table->foreignId('budget_period_id')->nullable()->constrained()->nullOnDelete();
            $table->uuid('sync_id')->nullable()->unique();
            $table->date('snapshot_on');
            $table->decimal('balance_amount', 15, 2)->default(0);
            $table->decimal('credit_utilized_amount', 15, 2)->nullable();
            $table->timestamp('synced_at')->nullable();
            $table->timestamps();

            $table->unique(['financial_account_id', 'snapshot_on']);
        });

        Schema::create('vaults', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('financial_account_id')->nullable()->constrained()->nullOnDelete();
            $table->uuid('sync_id')->nullable()->unique();
            $table->string('name');
            $table->decimal('target_amount', 15, 2)->nullable();
            $table->decimal('current_amount', 15, 2)->default(0);
            $table->date('target_on')->nullable();
            $table->string('currency_code', 3)->default('PHP');
            $table->enum('status', ['active', 'paused', 'completed', 'archived'])->default('active');
            $table->string('color')->nullable();
            $table->string('icon')->nullable();
            $table->timestamp('synced_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'status']);
        });

        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('budget_period_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('budget_bucket_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('budget_category_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('financial_account_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('destination_financial_account_id')->nullable()->constrained('financial_accounts')->nullOnDelete();
            $table->foreignId('vault_id')->nullable()->constrained()->nullOnDelete();
            $table->uuid('sync_id')->nullable()->unique();
            $table->enum('transaction_type', ['income', 'expense', 'transfer', 'savings_contribution', 'credit_payment', 'adjustment', 'rollover'])->default('expense');
            $table->enum('direction', ['inflow', 'outflow', 'transfer'])->default('outflow');
            $table->string('description');
            $table->decimal('amount', 15, 2);
            $table->string('currency_code', 3)->default('PHP');
            $table->date('occurred_on');
            $table->json('meta')->nullable();
            $table->timestamp('synced_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'occurred_on']);
            $table->index(['budget_period_id', 'budget_bucket_id']);
        });

        Schema::create('budget_variances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('budget_period_id')->constrained()->cascadeOnDelete();
            $table->foreignId('budget_bucket_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('budget_category_id')->nullable()->constrained()->nullOnDelete();
            $table->uuid('sync_id')->nullable()->unique();
            $table->decimal('projected_amount', 15, 2)->default(0);
            $table->decimal('actual_amount', 15, 2)->default(0);
            $table->decimal('difference_amount', 15, 2)->default(0);
            $table->string('status')->default('on_track');
            $table->timestamp('synced_at')->nullable();
            $table->timestamps();

            $table->unique(['budget_period_id', 'budget_bucket_id', 'budget_category_id'], 'budget_variance_scope_unique');
        });

        Schema::create('rollover_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('source_template_item_id')->nullable()->constrained('allocation_template_items')->nullOnDelete();
            $table->foreignId('target_template_item_id')->nullable()->constrained('allocation_template_items')->nullOnDelete();
            $table->foreignId('target_vault_id')->nullable()->constrained('vaults')->nullOnDelete();
            $table->uuid('sync_id')->nullable()->unique();
            $table->string('name');
            $table->enum('rollover_type', ['surplus_to_bucket', 'surplus_to_vault', 'carry_forward', 'zero_out'])->default('surplus_to_bucket');
            $table->decimal('maximum_amount', 15, 2)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamp('synced_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'is_active']);
        });

        Schema::create('premium_entitlements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->uuid('sync_id')->nullable()->unique();
            $table->string('plan_code');
            $table->enum('status', ['active', 'expired', 'canceled', 'refunded'])->default('active');
            $table->enum('source', ['manual', 'checkout', 'app_store', 'play_store'])->default('manual');
            $table->string('external_reference')->nullable();
            $table->decimal('amount_paid', 15, 2)->nullable();
            $table->string('currency_code', 3)->default('PHP');
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->timestamp('synced_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'status']);
        });

        Schema::create('export_jobs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('budget_period_id')->nullable()->constrained()->nullOnDelete();
            $table->uuid('sync_id')->nullable()->unique();
            $table->enum('export_type', ['csv', 'xlsx', 'pdf'])->default('csv');
            $table->enum('status', ['pending', 'processing', 'completed', 'failed'])->default('pending');
            $table->string('file_path')->nullable();
            $table->text('failure_reason')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('synced_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('export_jobs');
        Schema::dropIfExists('premium_entitlements');
        Schema::dropIfExists('rollover_rules');
        Schema::dropIfExists('budget_variances');
        Schema::dropIfExists('transactions');
        Schema::dropIfExists('vaults');
        Schema::dropIfExists('account_snapshots');
        Schema::dropIfExists('financial_accounts');
        Schema::dropIfExists('budget_categories');
        Schema::dropIfExists('budget_buckets');
        Schema::dropIfExists('budget_periods');
        Schema::dropIfExists('budget_profiles');
        Schema::dropIfExists('allocation_template_items');
        Schema::dropIfExists('allocation_templates');
    }
};
