<?php

namespace App\Livewire;

use App\Models\Budget;
use App\Models\Credit;
use Illuminate\Support\Carbon;
use Livewire\Component;

class BudgetTracker extends Component
{
    public string $budgetMonth = '';

    public string $budgetAmount = '';

    public string $filterMonth = '';

    public bool $showCreditsModal = false;

    public ?int $editingBudgetId = null;

    public string $creditAmount = '';

    public string $creditFrom = '';

    public string $creditDueDate = '';

    public ?string $note = null;

    public ?int $editingCreditId = null;

    public function mount(): void
    {
        $this->budgetMonth = now()->format('Y-m');
        $this->filterMonth = now()->format('Y-m');
        $this->creditDueDate = now()->toDateString();
    }

    public function saveBudget(): void
    {
        $validated = $this->validate([
            'budgetMonth' => ['required', 'date_format:Y-m'],
            'budgetAmount' => ['required', 'numeric', 'decimal:0,2', 'min:0.01', 'max:9999999999.99'],
        ]);

        $monthEnd = Carbon::createFromFormat('!Y-m', $validated['budgetMonth'])
            ->endOfMonth()
            ->toDateString();

        if ($this->editingBudgetId !== null) {
            $budget = Budget::findOrFail($this->editingBudgetId);

            if (Budget::whereDate('month', $monthEnd)
                ->whereKeyNot($budget->getKey())
                ->exists()) {
                $this->addError('budgetMonth', 'A budget already exists for that month.');

                return;
            }

            $budget->update([
                'month' => $monthEnd,
                'amount' => $validated['budgetAmount'],
            ]);
        } else {
            $budget = Budget::query()->whereDate('month', $monthEnd)->first();

            if ($budget) {
                $budget->update(['amount' => $validated['budgetAmount']]);
            } else {
                Budget::create([
                    'month' => $monthEnd,
                    'amount' => $validated['budgetAmount'],
                ]);
            }
        }

        $this->filterMonth = $validated['budgetMonth'];
        $this->editingBudgetId = null;
        $this->resetValidation();
        session()->flash('status', 'Budget saved.');
    }

    public function editBudget(int $id): void
    {
        $budget = Budget::findOrFail($id);

        $this->editingBudgetId = $budget->id;
        $this->budgetMonth = $budget->month->format('Y-m');
        $this->filterMonth = $this->budgetMonth;
        $this->budgetAmount = $budget->amount;
        $this->resetValidation();
    }

    public function cancelBudgetEdit(): void
    {
        $this->editingBudgetId = null;
        $this->budgetAmount = '';
        $this->budgetMonth = $this->filterMonth;
        $this->resetValidation();
    }

    public function deleteBudget(int $id): void
    {
        Budget::findOrFail($id)->delete();

        if ($this->editingBudgetId === $id) {
            $this->cancelBudgetEdit();
        }

        session()->flash('status', 'Budget deleted.');
    }

    public function saveCredit(): void
    {
        $validated = $this->validate([
            'creditAmount' => ['required', 'numeric', 'decimal:0,2', 'min:0.01', 'max:9999999999.99'],
            'creditFrom' => ['required', 'string', 'max:255'],
            'creditDueDate' => ['required', 'date'],
            'note' => [],
        ]);

        if ($this->editingCreditId !== null) {
            Credit::findOrFail($this->editingCreditId)->update([
                'amount' => $validated['creditAmount'],
                'credit_from' => $validated['creditFrom'],
                'due_date' => $validated['creditDueDate'],
                'note' => $validated['note'] ?? null,
            ]);
        } else {
            Credit::create([
                'amount' => $validated['creditAmount'],
                'credit_from' => $validated['creditFrom'],
                'due_date' => $validated['creditDueDate'],
                'note' => $validated['note'] ?? null,
            ]);
        }

        $this->filterMonth = Carbon::parse($validated['creditDueDate'])->format('Y-m');
        $this->editingCreditId = null;
        $this->creditAmount = '';
        $this->creditFrom = '';
        $this->creditDueDate = now()->toDateString();
        $this->note = null;
        $this->resetValidation();
        session()->flash('status', 'Credit saved.');
    }

    public function editCredit(int $id): void
    {
        $credit = Credit::findOrFail($id);

        $this->editingCreditId = $credit->id;
        $this->creditAmount = $credit->amount;
        $this->creditFrom = $credit->credit_from;
        $this->creditDueDate = $credit->due_date->toDateString();
        $this->note = $credit->note;
        $this->resetValidation();
    }

    public function cancelCreditEdit(): void
    {
        $this->editingCreditId = null;
        $this->creditAmount = '';
        $this->creditFrom = '';
        $this->creditDueDate = now()->toDateString();
        $this->resetValidation();
    }

    public function deleteCredit(int $id): void
    {
        Credit::findOrFail($id)->delete();

        if ($this->editingCreditId === $id) {
            $this->cancelCreditEdit();
        }

        session()->flash('status', 'Credit deleted.');
    }

    public function openCreditsModal(): void
    {
        $this->showCreditsModal = true;
    }

    public function closeCreditsModal(): void
    {
        $this->showCreditsModal = false;
    }

    public function render()
    {
        $selectedMonth = null;

        try {
            if ($this->filterMonth !== '') {
                $selectedMonth = Carbon::createFromFormat('!Y-m', $this->filterMonth);
            }
        } catch (\Throwable) {
            $selectedMonth = null;
        }

        $selectedMonthStart = $selectedMonth?->copy()->startOfMonth()->toDateString();
        $selectedMonthEnd = $selectedMonth?->copy()->endOfMonth()->toDateString();
        $selectedBudget = $selectedMonthEnd
            ? Budget::whereDate('month', $selectedMonthEnd)->first()
            : null;
        $credits = $selectedMonthStart && $selectedMonthEnd
            ? Credit::query()
                ->whereBetween('due_date', [$selectedMonthStart, $selectedMonthEnd])
                ->orderBy('due_date')
                ->orderBy('credit_from')
                ->get()
            : collect();
        $budgets = $selectedMonthEnd
            ? Budget::query()->whereDate('month', $selectedMonthEnd)->orderByDesc('month')->get()
            : collect();
        $creditsDueThisMonth = $credits->sum(fn (Credit $credit) => (float) $credit->amount);

        return view('livewire.budget-tracker', [
            'budgets' => $budgets,
            'credits' => $credits,
            'selectedBudget' => $selectedBudget,
            'selectedMonthLabel' => $selectedMonth?->format('F Y') ?? 'Selected month',
            'creditsDueThisMonth' => $creditsDueThisMonth,
            'remainingAfterCredits' => $selectedBudget
                ? (float) $selectedBudget->amount - (float) $creditsDueThisMonth
                : null,
        ]);
    }
}
