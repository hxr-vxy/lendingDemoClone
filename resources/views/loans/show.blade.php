<x-layouts.app title="View Loan">
    <a href="{{ route('debtors.show', $loan->debtor) }}">
        &larr; {{ $loan->debtor->fname }} {{ $loan->debtor->lname }}
    </a>

    <h1>Loan Details</h1>

    <div>
        <div>
            <h2>Loan Info</h2>
            <hr>

            <dl>
                <dt>Loan</dt>
                <dd>#{{ $loan->id }}</dd>
                <dt>Debtor</dt>
                <dd>
                    <a href="{{ route('debtors.show', $loan->debtor) }}">
                        {{ $loan->debtor->lname }}, {{ $loan->debtor->fname }}
                    </a>
                </dd>
                <dt>Type</dt>
                <dd>{{ ucfirst($loan->type) }}</dd>
                <dt>Principal</dt>
                <dd>₱{{ number_format($loan->principal, 2) }}</dd>
                <dt>Terms</dt>
                <dd>{{ $loan->terms }}</dd>
                <dt>Interest rate</dt>
                <dd>{{ $loan->interest_rate }}%</dd>
                <dt>Start date</dt>
                <dd>{{ $loan->start_date }}</dd>
                <dt>End date</dt>
                <dd>{{ $loan->end_date }}</dd>
                <dt>Release date</dt>
                <dd>{{ $loan->release_date }}</dd>
                <dt>Status</dt>
                <dd>{{ ucfirst($loan->status) }}</dd>
                @if ($loan->remarks)
                    <dt>Remarks</dt>
                    <dd>{{ $loan->remarks }}</dd>
                @endif
            </dl>
        </div>

        <div>
            <h2>Payment Schedules</h2>
            <hr>
            <p>
                {{ number_format($paymentSchedules->total()) }} {{ Str::plural('schedule', $paymentSchedules->total()) }}
            </p>

            <div>
                @forelse ($paymentSchedules as $schedule)
                    <div>
                        <span>
                            {{ $schedule->date }}
                            <span>
                                Principal ₱{{ number_format($schedule->principal, 2) }} &middot; Interest ₱{{ number_format($schedule->interest, 2) }}
                            </span>
                        </span>
                        <span>
                            <span>₱{{ number_format($schedule->payable, 2) }}</span>
                            <span>
                                Balance ₱{{ number_format($schedule->balance ?? 0, 2) }}
                            </span>
                        </span>
                    </div>
                @empty
                    <p>No payment schedules to display.</p>
                @endforelse
            </div>

            <div>
                {{ $paymentSchedules->links('pagination.plain') }}
            </div>
        </div>
    </div>
</x-layouts.app>
