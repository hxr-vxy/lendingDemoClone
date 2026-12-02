<x-layouts.app title="View Debtor">
    <a href="{{ route('debtors.index') }}">
        &larr; Debtors
    </a>

    <h1>Debtor Details</h1>

    <div>
        <div>
            <h2>Debtor Info</h2>
            <hr>

            <dl>
                <dt>Name</dt>
                <dd>{{ $debtor->fname }} {{ $debtor->lname }}</dd>
                <dt>Address</dt>
                <dd>{{ $debtor->barangay }}, {{ $debtor->town }}, {{ $debtor->province }}</dd>
                <dt>Email</dt>
                <dd>{{ $debtor->email }}</dd>
                <dt>Cell no.</dt>
                <dd>{{ $debtor->cell_no }}</dd>
                <dt>Occupation</dt>
                <dd>{{ $debtor->occupation }}</dd>
                <dt>Reference</dt>
                <dd>{{ $debtor->reference }} ({{ $debtor->reference_no }})</dd>
                <dt>Credit limit</dt>
                <dd>₱{{ number_format($debtor->credit_limit, 2) }}</dd>
            </dl>
        </div>

        <div>
            <h2>Loans</h2>
            <hr>
            <p>
                {{ number_format($loans->total()) }} {{ Str::plural('loan', $loans->total()) }}
            </p>

            <nav aria-label="Loans of {{ $debtor->fname }} {{ $debtor->lname }}">
                @forelse ($loans as $loan)
                    <div><a href="{{ route('loans.show', $loan) }}">
                        <span>
                            Loan #{{ $loan->id }}
                            <span>
                                {{ ucfirst($loan->type) }} &middot; {{ $loan->start_date }}
                            </span>
                        </span>
                        <span>
                            <span>₱{{ number_format($loan->principal, 2) }}</span>
                            <span>{{ ucfirst($loan->status) }}</span>
                        </span>
                    </a></div>
                @empty
                    <p>No loans to display.</p>
                @endforelse
            </nav>

            <div>
                {{ $loans->links('pagination.plain') }}
            </div>
        </div>
    </div>
</x-layouts.app>
