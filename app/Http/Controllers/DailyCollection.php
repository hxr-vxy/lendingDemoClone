<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DailyCollection extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'date' => ['nullable', 'date_format:Y-m-d'],
        ]);

        $date = Carbon::parse($validated['date'] ?? today())->toDateString();

        $payments = Payment::query()
            ->with('paidPaymentSchedules.paymentSchedule.loan.debtor')
            ->whereDate('paid_at', $date)
            ->orderBy('paid_at')
            ->orderBy('id')
            ->paginate(25)
            ->withQueryString();

        $amountTotal = Payment::query()
            ->whereDate('paid_at', $date)
            ->sum('amount');

        return view('daily-collection.index', [
            'date' => $date,
            'payments' => $payments,
            'amountTotal' => $amountTotal,
        ]);
    }
}
