<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LoanController extends Controller
{
    private const PER_PAGE = 15;

    private const TYPES = ['daily', 'weekly', 'monthly'];

    public function index(Request $request): View
    {
        $type = in_array($request->query('type'), self::TYPES, true) ? $request->query('type') : null;

        $loans = Loan::query()
            ->with('debtor')
            ->withSum('paymentSchedules as balance_total', 'balance')
            ->when($type, fn ($query) => $query->where('type', $type))
            ->orderByDesc('start_date')
            ->orderByDesc('id')
            ->paginate(self::PER_PAGE)
            ->withQueryString();

        return view('loans.index', ['loans' => $loans, 'types' => self::TYPES, 'type' => $type]);
    }

    public function show(Loan $loan): View
    {
        $loan->load('debtor');

        $paymentSchedules = $loan->paymentSchedules()
            ->orderBy('date')
            ->orderBy('id')
            ->paginate(self::PER_PAGE);

        return view('loans.show', ['loan' => $loan, 'paymentSchedules' => $paymentSchedules]);
    }
}
