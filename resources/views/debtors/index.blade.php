<x-layouts.app title="Debtors">
    <style>
        .debtors-table { border-collapse: collapse; }
        .debtors-table th,
        .debtors-table td { border: 1px solid black; padding: 4px 8px; text-align: left; }
    </style>

    <h1>Debtors</h1>

    <p>{{ number_format($debtors->total()) }} {{ Str::plural('debtor', $debtors->total()) }}</p>

    <table class="debtors-table">
        <caption>Debtor directory</caption>
        <thead>
            <tr>
                <th scope="col">name</th>
                <th scope="col">location</th>
                <th scope="col">occupation</th>
                <th scope="col">credit limit</th>
                <th scope="col">action</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($debtors as $debtor)
                <tr>
                    <td><a href="{{ route('debtors.show', ['debtor' => $debtor->id]) }}">{{ $debtor->lname }}, {{ $debtor->fname }}</a></td>
                    <td>{{ $debtor->town }}, {{ $debtor->province }}</td>
                    <td>{{ $debtor->occupation }}</td>
                    <td>₱{{ number_format($debtor->credit_limit, 2) }}</td>
                    <td>
                        <a href="{{ route('debtors.show', ['debtor' => $debtor->id]) }}"
                            aria-label="View {{ $debtor->fname }} {{ $debtor->lname }}">
                            View
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">No debtors to display.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $debtors->links('pagination.plain') }}
</x-layouts.app>
