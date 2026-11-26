@extends('layouts.app')

@section('content')
    <main class="page-shell">
        <header class="topbar">
            <div class="brand">
                <div class="brand-mark" aria-hidden="true"><svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="15" rx="3"></rect><path d="M3 9h18M16 14h2"></path></svg></div>
                <div>
                    <h1>Budget &amp; Credit</h1>
                    <p>Your monthly money overview</p>
                </div>
            </div>
            <div class="privacy-pill"><span class="privacy-dot"></span> Stored locally</div>
        </header>

        <livewire:budget-tracker />
        <p class="footer-note">A simple personal tracker · Amounts are shown without a currency symbol</p>
    </main>
@endsection
