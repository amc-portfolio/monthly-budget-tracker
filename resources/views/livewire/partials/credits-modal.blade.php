@if ($showCreditsModal)
    <div class="modal-backdrop" wire:click="closeCreditsModal" wire:keydown.escape.window="closeCreditsModal">
        <section class="modal-card" role="dialog" aria-modal="true" aria-labelledby="credits-modal-title" wire:click.stop>
            <header class="modal-header">
                <div>
                    <p class="modal-eyebrow">MONTHLY BREAKDOWN</p>
                    <h2 id="credits-modal-title">Credits due in {{ $selectedMonthLabel }}</h2>
                    <p class="modal-description">{{ $credits->count() }} {{ $credits->count() === 1 ? 'credit' : 'credits' }} in this month.</p>
                </div>
                <button class="modal-close" type="button" wire:click="closeCreditsModal" aria-label="Close details">&times;</button>
            </header>

            <div class="modal-total">
                <span>Total credits due</span>
                <strong>{{ number_format((float) $creditsDueThisMonth, 2) }}</strong>
            </div>

            @if ($credits->isEmpty())
                <div class="empty-state modal-empty">No credits due in {{ $selectedMonthLabel }}.</div>
            @else
                <div class="modal-credit-list">
                    @foreach ($credits as $credit)
                        <article class="modal-credit-row">
                            <div>
                                <div class="record-title">{{ $credit->credit_from }}</div>
                                <div class="record-meta">Due {{ $credit->due_date->format('M j, Y') }}</div>
                            </div>
                            <strong class="record-amount">{{ number_format((float) $credit->amount, 2) }}</strong>
                        </article>
                    @endforeach
                </div>
            @endif

            <footer class="modal-footer">
                <button class="button button-primary" type="button" wire:click="closeCreditsModal">Done</button>
            </footer>
        </section>
    </div>
@endif
