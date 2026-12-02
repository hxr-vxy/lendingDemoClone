<x-layouts.app title="Loans">
    <style>
        .loans-table { border-collapse: collapse; }
        .loans-table th,
        .loans-table td { border: 1px solid black; padding: 4px 8px; text-align: left; }
    </style>

    <h1>Loans</h1>

    <form method="GET" action="{{ route('loans.index') }}">
        <label for="type">Type</label>
        <select name="type" id="type">
            <option value="">All</option>
            @foreach ($types as $option)
                <option value="{{ $option }}" @selected($type === $option)>{{ ucfirst($option) }}</option>
            @endforeach
        </select>
        <button type="submit">Filter</button>
        @if ($type)
            <a href="{{ route('loans.index') }}">Clear</a>
        @endif
    </form>

    <p>{{ number_format($loans->total()) }} {{ Str::plural('loan', $loans->total()) }}</p>

    <table class="loans-table">
        <caption>Loan directory</caption>
        <thead>
            <tr>
                <th scope="col">id</th>
                <th scope="col">debtor</th>
                <th scope="col">type</th>
                <th scope="col">terms</th>
                <th scope="col">principal</th>
                <th scope="col">balance</th>
                <th scope="col">action</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($loans as $loan)
                <tr>
                    <td>{{ $loan->id }}</td>
                    <td><a href="{{ route('debtors.show', ['debtor' => $loan->debtor_id]) }}">{{ $loan->debtor->lname }}, {{ $loan->debtor->fname }}</a></td>
                    <td>{{ ucfirst($loan->type) }}</td>
                    <td>{{ $loan->terms }}</td>
                    <td>₱{{ number_format($loan->principal, 2) }}</td>
                    <td>₱{{ number_format($loan->balance_total ?? 0, 2) }}</td>
                    <td><a href="{{ route('loans.show', ['loan' => $loan->id]) }}" aria-label="View loan {{ $loan->id }}">View</a></td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No loans to display.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $loans->links('pagination.plain') }}
</x-layouts.app>
