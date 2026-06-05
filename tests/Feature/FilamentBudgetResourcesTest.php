<?php

namespace Tests\Feature;

use App\Filament\Resources\AllocationTemplates\AllocationTemplateResource;
use App\Filament\Resources\AllocationTemplates\RelationManagers\ItemsRelationManager;
use App\Filament\Resources\BudgetCategories\BudgetCategoryResource;
use App\Filament\Resources\BudgetPeriods\BudgetPeriodResource;
use App\Filament\Resources\BudgetPeriods\RelationManagers\BucketsRelationManager;
use App\Filament\Resources\BudgetPeriods\RelationManagers\TransactionsRelationManager;
use App\Filament\Resources\FinancialAccounts\FinancialAccountResource;
use App\Filament\Resources\FinancialAccounts\RelationManagers\SnapshotsRelationManager;
use App\Filament\Resources\FinancialAccounts\RelationManagers\VaultsRelationManager;
use App\Filament\Resources\Transactions\TransactionResource;
use App\Filament\Resources\Vaults\RelationManagers\RolloverRulesRelationManager;
use App\Filament\Resources\Vaults\VaultResource;
use App\Models\AllocationTemplate;
use App\Models\BudgetCategory;
use App\Models\BudgetPeriod;
use App\Models\FinancialAccount;
use App\Models\Transaction;
use App\Models\Vault;
use Tests\TestCase;

class FilamentBudgetResourcesTest extends TestCase
{
    public function test_budget_resources_are_bound_to_the_expected_models(): void
    {
        $this->assertSame(AllocationTemplate::class, AllocationTemplateResource::getModel());
        $this->assertSame(BudgetCategory::class, BudgetCategoryResource::getModel());
        $this->assertSame(BudgetPeriod::class, BudgetPeriodResource::getModel());
        $this->assertSame(FinancialAccount::class, FinancialAccountResource::getModel());
        $this->assertSame(Transaction::class, TransactionResource::getModel());
        $this->assertSame(Vault::class, VaultResource::getModel());
    }

    public function test_budget_resources_have_admin_navigation_metadata(): void
    {
        $this->assertSame('Budgeting', AllocationTemplateResource::getNavigationGroup());
        $this->assertSame('Budgeting', BudgetCategoryResource::getNavigationGroup());
        $this->assertSame('Budgeting', BudgetPeriodResource::getNavigationGroup());
        $this->assertSame('Wallet', FinancialAccountResource::getNavigationGroup());
        $this->assertSame('Activity', TransactionResource::getNavigationGroup());
        $this->assertSame('Goals', VaultResource::getNavigationGroup());

        $this->assertSame('name', AllocationTemplateResource::getRecordTitleAttribute());
        $this->assertSame('name', BudgetCategoryResource::getRecordTitleAttribute());
        $this->assertSame('name', BudgetPeriodResource::getRecordTitleAttribute());
        $this->assertSame('name', FinancialAccountResource::getRecordTitleAttribute());
        $this->assertSame('description', TransactionResource::getRecordTitleAttribute());
        $this->assertSame('name', VaultResource::getRecordTitleAttribute());
    }

    public function test_parent_resources_expose_their_child_relation_managers(): void
    {
        $this->assertContains(ItemsRelationManager::class, AllocationTemplateResource::getRelations());
        $this->assertContains(BucketsRelationManager::class, BudgetPeriodResource::getRelations());
        $this->assertContains(TransactionsRelationManager::class, BudgetPeriodResource::getRelations());
        $this->assertContains(SnapshotsRelationManager::class, FinancialAccountResource::getRelations());
        $this->assertContains(VaultsRelationManager::class, FinancialAccountResource::getRelations());
        $this->assertContains(RolloverRulesRelationManager::class, VaultResource::getRelations());
    }
}
