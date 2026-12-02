<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DebtorControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guests_can_browse_debtors_and_find_the_view_link(): void
    {
        $this->withoutVite();
        $debtorId = $this->insertDebtor();

        $response = $this->get(route('debtors.index'));

        $response->assertOk()
            ->assertSeeText('Reyes, Ana')
            ->assertSee(route('debtors.show', $debtorId));
    }

    public function test_guests_see_an_empty_state_when_there_are_no_debtors(): void
    {
        $this->withoutVite();

        $this->get(route('debtors.index'))
            ->assertOk()
            ->assertSeeText('No debtors to display.');
    }

    public function test_debtors_are_paginated_by_fifteen(): void
    {
        $this->withoutVite();
        foreach (range(1, 16) as $number) {
            $this->insertDebtor("debtor{$number}@example.test", sprintf('Lname%02d', $number));
        }

        $this->get(route('debtors.index'))
            ->assertOk()
            ->assertSeeText('Lname15')
            ->assertDontSeeText('Lname16');
    }

    public function test_the_debtor_page_lists_its_loans_as_links_paginated_by_fifteen(): void
    {
        $this->withoutVite();
        $debtorId = $this->insertDebtor();
        $loanIds = collect(range(1, 16))->map(fn (int $number) => $this->insertLoan($debtorId, $number));

        $response = $this->get(route('debtors.show', $debtorId));

        $response->assertOk()
            ->assertViewIs('debtors.show')
            ->assertSeeText('Ana Reyes')
            ->assertSee(route('loans.show', $loanIds->last()))
            ->assertViewHas('loans', fn ($loans) => $loans->count() === 15 && $loans->total() === 16);
    }

    public function test_loans_index_is_paginated_by_fifteen_and_links_to_the_loan(): void
    {
        $this->withoutVite();
        $debtorId = $this->insertDebtor();
        $loanIds = collect(range(1, 16))->map(fn (int $number) => $this->insertLoan($debtorId, $number));

        $this->get(route('loans.index'))
            ->assertOk()
            ->assertSee(route('loans.show', $loanIds->last()))
            ->assertViewHas('loans', fn ($loans) => $loans->count() === 15 && $loans->total() === 16);
    }

    public function test_loans_can_be_filtered_by_type(): void
    {
        $this->withoutVite();
        $debtorId = $this->insertDebtor();
        $monthlyId = $this->insertLoan($debtorId, 1);
        $dailyId = $this->insertLoan($debtorId, 2);
        DB::table('loans')->where('id', $dailyId)->update(['type' => 'daily']);

        $this->get(route('loans.index', ['type' => 'daily']))
            ->assertOk()
            ->assertSee(route('loans.show', $dailyId))
            ->assertDontSee(route('loans.show', $monthlyId));
    }

    public function test_the_loan_page_shows_loan_info_and_paginated_payment_schedules(): void
    {
        $this->withoutVite();
        $debtorId = $this->insertDebtor();
        $loanId = $this->insertLoan($debtorId, 1);
        foreach (range(1, 16) as $day) {
            DB::table('payment_schedules')->insert([
                'loan_id' => $loanId,
                'date' => sprintf('2026-02-%02d', $day),
                'payable' => 1000,
                'principal' => 900,
                'interest' => 100,
                'balance' => 5000,
            ]);
        }

        $this->get(route('loans.show', $loanId))
            ->assertOk()
            ->assertViewIs('loans.show')
            ->assertSeeText('Reyes, Ana')
            ->assertViewHas('paymentSchedules', fn ($schedules) => $schedules->count() === 15 && $schedules->total() === 16);
    }

    public function test_the_view_page_returns_not_found_for_a_missing_debtor(): void
    {
        $this->get(route('debtors.show', 1))->assertNotFound();
    }

    private function insertLoan(int $debtorId, int $number): int
    {
        return DB::table('loans')->insertGetId([
            'debtor_id' => $debtorId,
            'type' => 'monthly',
            'principal' => 10000 + $number,
            'terms' => 12,
            'interest_rate' => 3,
            'start_date' => '2026-01-01',
            'end_date' => '2026-12-31',
            'status' => 'approved',
            'release_date' => '2026-01-01',
        ]);
    }

    private function insertDebtor(string $email = 'ana@example.test', string $lname = 'Reyes'): int
    {
        return DB::table('debtors')->insertGetId([
            'fname' => 'Ana',
            'lname' => $lname,
            'barangay' => 'Poblacion',
            'town' => 'Dauis',
            'province' => 'Bohol',
            'email' => $email,
            'cell_no' => '09000000001',
            'reference' => 'Leo Reyes',
            'reference_no' => '09000000002',
            'occupation' => 'Teacher',
            'credit_limit' => 30000,
        ]);
    }
}
