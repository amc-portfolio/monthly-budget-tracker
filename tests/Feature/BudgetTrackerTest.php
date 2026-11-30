<?php

namespace Tests\Feature;

use App\Livewire\BudgetTracker;
use App\Models\Budget;
use App\Models\Credit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class BudgetTrackerTest extends TestCase
{
    use RefreshDatabase;

    public function test_budget_month_is_saved_as_month_end_and_existing_month_is_updated(): void
    {
        Livewire::test(BudgetTracker::class)
            ->set('budgetMonth', '2026-02')
            ->set('budgetAmount', '1200.00')
            ->call('saveBudget')
            ->assertHasNoErrors();

        $budget = Budget::query()->whereDate('month', '2026-02-28')->firstOrFail();
        $this->assertSame('1200.00', $budget->amount);

        Livewire::test(BudgetTracker::class)
            ->set('budgetMonth', '2026-02')
            ->set('budgetAmount', '1450.00')
            ->call('saveBudget')
            ->assertHasNoErrors();

        $this->assertDatabaseCount('budgets', 1);
        $updatedBudget = Budget::query()->whereDate('month', '2026-02-28')->firstOrFail();
        $this->assertSame('1450.00', $updatedBudget->amount);
    }

    public function test_credit_can_be_added_and_is_shown_in_the_list(): void
    {
        Livewire::test(BudgetTracker::class)
            ->set('creditAmount', '350.50')
            ->set('creditFrom', 'Side project')
            ->set('creditDueDate', '2026-03-15')
            ->call('saveCredit')
            ->assertHasNoErrors()
            ->assertSee('Side project')
            ->assertSee('350.50');

        $credit = Credit::query()->firstOrFail();
        $this->assertSame('350.50', $credit->amount);
        $this->assertSame('Side project', $credit->credit_from);
        $this->assertSame('2026-03-15', $credit->due_date->toDateString());
    }

    public function test_invalid_budget_and_credit_amounts_are_rejected(): void
    {
        Livewire::test(BudgetTracker::class)
            ->set('budgetMonth', '2026-03')
            ->set('budgetAmount', '-1')
            ->call('saveBudget')
            ->assertHasErrors(['budgetAmount']);

        Livewire::test(BudgetTracker::class)
            ->set('creditAmount', '0')
            ->set('creditFrom', 'Employer')
            ->set('creditDueDate', '2026-03-15')
            ->call('saveCredit')
            ->assertHasErrors(['creditAmount']);
    }

    public function test_date_filter_shows_only_the_selected_month_by_defaulting_to_current_month(): void
    {
        Budget::create(['month' => '2026-04-30', 'amount' => '2500.00']);
        Budget::create(['month' => '2026-05-31', 'amount' => '3100.00']);
        Credit::create(['amount' => '120.50', 'credit_from' => 'April client', 'due_date' => '2026-04-15']);
        Credit::create(['amount' => '50.00', 'credit_from' => 'May client', 'due_date' => '2026-05-10']);

        Livewire::test(BudgetTracker::class)
            ->assertSet('filterMonth', now()->format('Y-m'));

        Livewire::test(BudgetTracker::class)
            ->set('filterMonth', '2026-04')
            ->assertSee('April 2026')
            ->assertSee('April client')
            ->assertSee('120.50')
            ->assertDontSee('May client')
            ->assertDontSee('May 2026');
    }

    public function test_credits_due_details_modal_lists_only_credits_in_the_filtered_month(): void
    {
        Credit::create(['amount' => '120.50', 'credit_from' => 'April client', 'due_date' => '2026-04-15']);
        Credit::create(['amount' => '50.00', 'credit_from' => 'May client', 'due_date' => '2026-05-10']);

        Livewire::test(BudgetTracker::class)
            ->set('filterMonth', '2026-04')
            ->call('openCreditsModal')
            ->assertSet('showCreditsModal', true)
            ->assertSee('Credits due in April 2026')
            ->assertSee('April client')
            ->assertSee('Apr 15, 2026')
            ->assertDontSee('May client')
            ->call('closeCreditsModal')
            ->assertSet('showCreditsModal', false);
    }

    public function test_dashboard_route_displays_the_livewire_tracker(): void
    {
        $this->get('/dashboard')
            ->assertOk()
            ->assertSeeLivewire(BudgetTracker::class);
    }
}
