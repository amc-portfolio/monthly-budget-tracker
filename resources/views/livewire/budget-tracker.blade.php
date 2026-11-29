<section>
    <div class="intro">
        <h2>Plan the month. Stay on top of credits.</h2>
        <p>Set a budget for each month and keep upcoming credits in one place.</p>
    </div>

    <div class="month-filter">
        <div>
            <label for="filterMonth">Viewing month</label>
            <p>Budget and credit details below are filtered to {{ $selectedMonthLabel }}.</p>
        </div>
        <input id="filterMonth" type="month" wire:model.live="filterMonth" aria-label="Filter by month">
    </div>

    @if (session()->has('status'))
        <div class="notice" role="status">{{ session('status') }}</div>
    @endif

    <div class="summary-grid">
        <article class="summary-card">
            <div>
                <div class="summary-label">{{ $selectedMonthLabel }} budget</div>
                <div class="summary-note">Set or update this month's limit</div>
            </div>
            <div class="summary-value">{{ $selectedBudget ? number_format((float) $selectedBudget->amount, 2) : '—' }}</div>
        </article>
        <article class="summary-card credits-summary">
            <div>
                <div class="summary-label">Credits due in {{ $selectedMonthLabel }}</div>
                <div class="summary-note">Based on the selected month</div>
            </div>
            <div class="summary-value">{{ number_format((float) $creditsDueThisMonth, 2) }}</div>
            <button class="button button-link summary-action" type="button" wire:click="openCreditsModal">View details</button>
        </article>
        <article class="summary-card">
            <div>
                <div class="summary-label">Budget after credits</div>
                <div class="summary-note">Budget minus listed credits due</div>
            </div>
            <div class="summary-value">{{ $remainingAfterCredits !== null ? number_format($remainingAfterCredits, 2) : '—' }}</div>
        </article>
    </div>

    <div class="content-grid">
        <section class="panel" aria-labelledby="budget-heading">
            <div class="panel-head">
                <div>
                    <h2 class="panel-title" id="budget-heading">Monthly budgets</h2>
                    <p class="panel-subtitle">Choose a month and enter the amount. The saved date is the last day of that month.</p>
                </div>
            </div>
            <div class="panel-body">
                <form wire:submit="saveBudget">
                    <div class="form-grid">
                        <div class="field">
                            <label for="budgetMonth">Month</label>
                            <input id="budgetMonth" type="month" wire:model="budgetMonth" required>
                            @error('budgetMonth') <p class="field-error">{{ $message }}</p> @enderror
                        </div>
                        <div class="field">
                            <label for="budgetAmount">Budget amount</label>
                            <input id="budgetAmount" type="number" step="0.01" min="0.01" inputmode="decimal" placeholder="0.00" wire:model="budgetAmount" required>
                            @error('budgetAmount') <p class="field-error">{{ $message }}</p> @enderror
                        </div>
                    </div>
                    <div class="form-actions">
                        <button class="button button-primary" type="submit">{{ $editingBudgetId ? 'Update budget' : 'Save budget' }}</button>
                        @if ($editingBudgetId)
                            <button class="button button-quiet" type="button" wire:click="cancelBudgetEdit">Cancel</button>
                        @endif
                    </div>
                </form>

                <div class="list-wrap">
                    <div class="list-heading">
                        <h3>Budget for selected month</h3>
                        <span class="count">{{ $budgets->count() }}</span>
                    </div>
                    @if ($budgets->isEmpty())
                        <div class="empty-state">No budget set for {{ $selectedMonthLabel }} yet. Add it above.</div>
                    @else
                        <div class="records">
                            @foreach ($budgets as $budget)
                                <article class="record">
                                    <div class="record-main">
                                        <div class="record-title">{{ $budget->month->format('F Y') }}</div>
                                        <div class="record-meta">Month ends {{ $budget->month->format('M j, Y') }}</div>
                                    </div>
                                    <div class="record-right">
                                        <span class="record-amount">{{ number_format((float) $budget->amount, 2) }}</span>
                                        <div class="record-actions">
                                            <button class="button button-link" type="button" wire:click="editBudget({{ $budget->id }})">Edit</button>
                                            <button class="button button-link danger" type="button" wire:click="deleteBudget({{ $budget->id }})" wire:confirm="Delete this month's budget?">Delete</button>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </section>

        <section class="panel" aria-labelledby="credits-heading">
            <div class="panel-head">
                <div>
                    <h2 class="panel-title" id="credits-heading">Credits</h2>
                    <p class="panel-subtitle">Track the amount, who it is from, and when it is due.</p>
                </div>
            </div>
            <div class="panel-body">
                <form wire:submit="saveCredit">
                    <div class="form-grid">
                        <div class="field">
                            <label for="creditAmount">Amount</label>
                            <input id="creditAmount" type="number" step="0.01" min="0.01" inputmode="decimal" placeholder="0.00" wire:model="creditAmount" required>
                            @error('creditAmount') <p class="field-error">{{ $message }}</p> @enderror
                        </div>
                        <div class="field">
                            <label for="creditDueDate">Due date</label>
                            <input id="creditDueDate" type="date" wire:model="creditDueDate" required>
                            @error('creditDueDate') <p class="field-error">{{ $message }}</p> @enderror
                        </div>
                        <div class="field full">
                            <label for="creditFrom">Credit from</label>
                            <input id="creditFrom" type="text" maxlength="255" placeholder="e.g. Salary, client, or lender" wire:model="creditFrom" required>
                            @error('creditFrom') <p class="field-error">{{ $message }}</p> @enderror
                        </div>
                        <div class="field full">
                            <label for="note">Note</label>
                            <input id="note" type="text" maxlength="255" wire:model="note" required>
                            @error('note') <p class="field-error">{{ $message }}</p> @enderror
                        </div> 
                    </div>
                    <div class="form-actions">
                        <button class="button button-primary" type="submit">{{ $editingCreditId ? 'Update credit' : 'Add credit' }}</button>
                        @if ($editingCreditId)
                            <button class="button button-quiet" type="button" wire:click="cancelCreditEdit">Cancel</button>
                        @endif
                    </div>
                </form>

                <div class="list-wrap">
                    <div class="list-heading">
                        <h3>Credits for selected month</h3>
                        <span class="count">{{ $credits->count() }}</span>
                    </div>
                    @if ($credits->isEmpty())
                        <div class="empty-state">No credits due in {{ $selectedMonthLabel }}.</div>
                    @else
                        <div class="records">
                            @foreach ($credits as $credit)
                                <article class="record">
                                    <div class="record-main">
                                        <div class="record-title">{{ $credit->credit_from }}</div>
                                        <div class="record-meta">Due {{ $credit->due_date->format('M j, Y') }}</div>
                                    </div>
                                    <div class="record-right">
                                        <span class="record-amount">{{ number_format((float) $credit->amount, 2) }}</span>
                                        <div class="record-actions">
                                            <button class="button button-link" type="button" wire:click="editCredit({{ $credit->id }})">Edit</button>
                                            <button class="button button-link danger" type="button" wire:click="deleteCredit({{ $credit->id }})" wire:confirm="Delete this credit?">Delete</button>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </section>
    </div>

    @include('livewire.partials.credits-modal')
</section>
