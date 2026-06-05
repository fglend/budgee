<?php

namespace Tests\Feature;

use App\Models\AllocationTemplate;
use App\Models\BudgetBucket;
use App\Models\BudgetCategory;
use App\Models\BudgetPeriod;
use App\Models\BudgetProfile;
use App\Models\FinancialAccount;
use App\Models\PremiumEntitlement;
use App\Models\RolloverRule;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Vault;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BudgetingDomainTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_define_dynamic_allocation_template_and_snapshot_it_for_a_budget_period(): void
    {
        $user = User::factory()->create();

        $template = AllocationTemplate::query()->create([
            'user_id' => $user->id,
            'name' => 'Debt Crusher',
            'slug' => 'debt-crusher',
            'description' => 'A custom budget split for aggressive debt payoff.',
            'is_default' => true,
            'is_active' => true,
        ]);

        $templateItems = collect([
            ['name' => 'Needs', 'bucket_type' => 'spending', 'percentage' => 45, 'color' => '#246659', 'icon' => 'home', 'sort_order' => 1],
            ['name' => 'Wants', 'bucket_type' => 'spending', 'percentage' => 20, 'color' => '#6b5d2f', 'icon' => 'restaurant', 'sort_order' => 2],
            ['name' => 'Savings', 'bucket_type' => 'saving', 'percentage' => 20, 'color' => '#306271', 'icon' => 'savings', 'sort_order' => 3],
            ['name' => 'Debt', 'bucket_type' => 'debt', 'percentage' => 15, 'color' => '#ba1a1a', 'icon' => 'credit_card', 'sort_order' => 4],
        ])->map(fn (array $attributes) => $template->items()->create($attributes));

        $profile = BudgetProfile::query()->create([
            'user_id' => $user->id,
            'active_allocation_template_id' => $template->id,
            'currency_code' => 'PHP',
            'budget_method' => 'custom',
            'payday_day' => 15,
            'starts_on_day' => 1,
            'timezone' => 'Asia/Manila',
        ]);

        $period = BudgetPeriod::query()->create([
            'user_id' => $user->id,
            'allocation_template_id' => $template->id,
            'name' => 'April 2024',
            'starts_on' => '2024-04-01',
            'ends_on' => '2024-04-30',
            'active_income_amount' => 40000,
            'currency_code' => 'PHP',
            'status' => 'active',
        ]);

        $templateItems->each(fn ($item) => BudgetBucket::query()->create([
            'budget_period_id' => $period->id,
            'allocation_template_item_id' => $item->id,
            'name' => $item->name,
            'bucket_type' => $item->bucket_type,
            'percentage' => $item->percentage,
            'budgeted_amount' => 40000 * ($item->percentage / 100),
            'color' => $item->color,
            'icon' => $item->icon,
            'sort_order' => $item->sort_order,
        ]));

        $this->assertSame(100.0, (float) $template->items()->sum('percentage'));
        $this->assertSame(100.0, (float) $period->buckets()->sum('percentage'));
        $this->assertTrue($profile->activeAllocationTemplate->is($template));
        $this->assertTrue($user->allocationTemplates->contains($template));
        $this->assertDatabaseHas('budget_buckets', [
            'budget_period_id' => $period->id,
            'name' => 'Debt',
            'bucket_type' => 'debt',
            'budgeted_amount' => 6000,
        ]);
    }

    public function test_transactions_accounts_vaults_rollover_rules_and_premium_entitlements_are_connected(): void
    {
        $user = User::factory()->create();

        $template = AllocationTemplate::query()->create([
            'user_id' => $user->id,
            'name' => 'Balance 50/30/20',
            'slug' => 'balance-50-30-20',
            'is_default' => true,
            'is_active' => true,
        ]);

        $wantsTemplateItem = $template->items()->create([
            'name' => 'Wants',
            'bucket_type' => 'spending',
            'percentage' => 30,
            'sort_order' => 2,
        ]);

        $period = BudgetPeriod::query()->create([
            'user_id' => $user->id,
            'allocation_template_id' => $template->id,
            'name' => 'April 2024',
            'starts_on' => '2024-04-01',
            'ends_on' => '2024-04-30',
            'active_income_amount' => 40000,
            'currency_code' => 'PHP',
            'status' => 'active',
        ]);

        $bucket = BudgetBucket::query()->create([
            'budget_period_id' => $period->id,
            'allocation_template_item_id' => $wantsTemplateItem->id,
            'name' => 'Wants',
            'bucket_type' => 'spending',
            'percentage' => 30,
            'budgeted_amount' => 12000,
            'sort_order' => 2,
        ]);

        $category = BudgetCategory::query()->create([
            'user_id' => $user->id,
            'name' => 'Dining Out',
            'bucket_type' => 'spending',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $account = FinancialAccount::query()->create([
            'user_id' => $user->id,
            'name' => 'Maya Savings',
            'institution_name' => 'Maya',
            'account_type' => 'ewallet',
            'current_balance' => 89400,
            'currency_code' => 'PHP',
            'is_active' => true,
        ]);

        $vault = Vault::query()->create([
            'user_id' => $user->id,
            'financial_account_id' => $account->id,
            'name' => 'Travel Fund',
            'target_amount' => 50000,
            'current_amount' => 15000,
            'currency_code' => 'PHP',
            'status' => 'active',
        ]);

        $transaction = Transaction::query()->create([
            'user_id' => $user->id,
            'budget_period_id' => $period->id,
            'budget_bucket_id' => $bucket->id,
            'budget_category_id' => $category->id,
            'financial_account_id' => $account->id,
            'vault_id' => $vault->id,
            'transaction_type' => 'expense',
            'direction' => 'outflow',
            'description' => 'Bistro Dining',
            'amount' => 1200,
            'currency_code' => 'PHP',
            'occurred_on' => '2024-04-10',
        ]);

        $rolloverRule = RolloverRule::query()->create([
            'user_id' => $user->id,
            'source_template_item_id' => $wantsTemplateItem->id,
            'target_vault_id' => $vault->id,
            'name' => 'Wants surplus to travel',
            'rollover_type' => 'surplus_to_vault',
            'is_active' => true,
        ]);

        $entitlement = PremiumEntitlement::query()->create([
            'user_id' => $user->id,
            'plan_code' => 'balance_pass_lifetime',
            'status' => 'active',
            'source' => 'manual',
            'amount_paid' => 2490,
            'currency_code' => 'PHP',
            'starts_at' => now(),
        ]);

        $this->assertTrue($period->transactions->contains($transaction));
        $this->assertTrue($account->transactions->contains($transaction));
        $this->assertTrue($vault->transactions->contains($transaction));
        $this->assertTrue($rolloverRule->targetVault->is($vault));
        $this->assertTrue($user->premiumEntitlements->contains($entitlement));
    }
}
