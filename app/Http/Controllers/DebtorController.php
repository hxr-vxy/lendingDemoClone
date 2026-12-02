<?php

namespace App\Http\Controllers;

use App\Models\Debtor;
use Illuminate\View\View;

class DebtorController extends Controller
{
    private const PER_PAGE = 15;

    public function index(): View
    {
        $debtors = Debtor::query()
            ->orderBy('lname')
            ->orderBy('fname')
            ->orderBy('id')
            ->paginate(self::PER_PAGE);

        return view('debtors.index', ['debtors' => $debtors]);
    }

    public function show(Debtor $debtor): View
    {
        $loans = $debtor->loans()
            ->orderByDesc('start_date')
            ->orderByDesc('id')
            ->paginate(self::PER_PAGE);

        return view('debtors.show', ['debtor' => $debtor, 'loans' => $loans]);
    }
}
