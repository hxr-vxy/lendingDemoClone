<x-layouts.app title="Daily Collection">
    <style>
        .collection-table { border-collapse: collapse; }
        .collection-table th,
        .collection-table td { border: 1px solid black; padding: 4px 8px; text-align: left; vertical-align: top; }
        .allocation-list { margin: 0; padding-left: 16px; }
    </style>

    <h1>Daily Collection</h1>

    <form method="GET" action="{{ route('daily-collection.index') }}">
        <label for="date">Date</label>
        <input type="date" name="date" id="date" value="{{ $date }}" required>
        <button type="submit">GO</button>
        @error('date')
            <span role="alert">{{ $message }}</span>
        @enderror
    </form>

    <h2>Collection for {{ \Illuminate\Support\Carbon::parse($date)->format('F j, Y (l)') }}</h2>

    <p>{{ number_format($payments->total()) }} {{ Str::plural('payment', $payments->total()) }} collected</p>

    <table class="collection-table">
        <caption>Payments received on {{ $date }}</caption>
        <thead>
            <tr>
                <th scope="col">time</th>
                <th scope="col">loan ID</th>
                <th scope="col">debtor</th>
                <th scope="col">amount paid</th>
                <th scope="col">payment allocation</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($payments as $payment)
                @php
                    $allocations = $payment->paidPaymentSchedules;
                    $loans = $allocations->map(fn ($allocation) => $allocation->paymentSchedule->loan)->unique('id');
                    $debtors = $loans->map(fn ($loan) => $loan->debtor)->unique('id');
                @endphp
                <tr>
                    <td>{{ $payment->paid_at->format('h:i A') }}</td>
                    <td>
                        @foreach ($loans as $loan)
                            <div><a href="{{ route('loans.show', ['loan' => $loan->id]) }}" aria-label="View loan {{ $loan->id }}">#{{ $loan->id }}</a></div>
                        @endforeach
                    </td>
                    <td>
                        @foreach ($debtors as $debtor)
                            <div><a href="{{ route('debtors.show', ['debtor' => $debtor->id]) }}">{{ $debtor->lname }}, {{ $debtor->fname }}</a></div>
                        @endforeach
                    </td>
                    <td>₱{{ number_format($payment->amount, 2) }}</td>
                    <td>
                        <ul class="allocation-list">
                            @foreach ($allocations as $allocation)
                                <li>
                                    ID #{{ $allocation->payment_schedule_id }}
                                    &middot; {{ $allocation->paymentSchedule->date }}
                                    &middot; ₱{{ number_format($allocation->amount, 2) }}
                                    &middot; Balance ₱{{ number_format($allocation->paymentSchedule->balance ?? 0, 2) }}
                                </li>
                            @endforeach
                        </ul>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">No collections recorded for this date.</td>
                </tr>
            @endforelse
        </tbody>
        @if ($payments->total() > 0)
            <tfoot>
                <tr>
                    <th scope="row" colspan="3">Total collected</th>
                    <td>₱{{ number_format($amountTotal, 2) }}</td>
                    <td></td>
                </tr>
            </tfoot>
        @endif
    </table>

    {{ $payments->links('pagination.plain') }}
</x-layouts.app>
