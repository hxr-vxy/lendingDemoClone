<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DailyCollectionTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_the_page_shows_the_date_filter_and_go_button(): void
    {
        $this->withoutVite();

        $this->get(route('daily-collection.index'))
            ->assertOk()
            ->assertViewIs('daily-collection.index')
            ->assertSee('type="date"', false)
            ->assertSeeText('GO');
    }

    public function test_only_payments_made_on_the_selected_date_are_shown(): void
    {
        $this->withoutVite();
        $loanId = $this->insertLoan($this->insertDebtor());
        $scheduleId = $this->insertSchedule($loanId, '2026-03-10');
        $this->insertPayment(1, '2026-03-10 09:30:00', 1500, $scheduleId);
        $this->insertPayment(2, '2026-03-11 10:00:00', 2750, $scheduleId);

        $this->get(route('daily-collection.index', ['date' => '2026-03-10']))
            ->assertOk()
            ->assertSeeText('₱1,500.00')
            ->assertDontSeeText('₱2,750.00');
    }

    public function test_each_payment_shows_time_loan_debtor_amount_and_allocation(): void
    {
        $this->withoutVite();
        $loanId = $this->insertLoan($this->insertDebtor());
        $scheduleId = $this->insertSchedule($loanId, '2026-03-10', 4000);
        $this->insertPayment(1, '2026-03-10 14:05:00', 600, $scheduleId);

        $this->get(route('daily-collection.index', ['date' => '2026-03-10']))
            ->assertOk()
            ->assertSeeText('02:05 PM')
            ->assertSeeText("#{$loanId}")
            ->assertSeeText('Reyes, Ana')
            ->assertSeeText('₱600.00')
            ->assertSeeText("ID #{$scheduleId}")
            ->assertSeeText('2026-03-10')
            ->assertSeeText('Balance ₱4,000.00')
            ->assertSee(route('loans.show', $loanId));
    }

    public function test_an_empty_state_is_shown_when_nothing_was_collected(): void
    {
        $this->withoutVite();

        $this->get(route('daily-collection.index', ['date' => '2026-03-10']))
            ->assertOk()
            ->assertSeeText('No collections recorded for this date.');
    }

    public function test_an_invalid_date_is_rejected(): void
    {
        $this->withoutVite();

        $this->get(route('daily-collection.index', ['date' => 'not-a-date']))
            ->assertSessionHasErrors('date');
    }

    private function insertPayment(int $receiptNo, string $paidAt, float $amount, int $scheduleId): int
    {
        $paymentId = DB::table('payments')->insertGetId([
            'receipt_no' => $receiptNo,
            'paid_at' => $paidAt,
            'method' => 'cash',
            'amount' => $amount,
            'payor' => 'Ana Reyes',
        ]);

        DB::table('paid_payment_schedules')->insert([
            'payment_id' => $paymentId,
            'payment_schedule_id' => $scheduleId,
            'amount' => $amount,
            'principal' => $amount * 0.9,
            'interest' => $amount * 0.1,
        ]);

        return $paymentId;
    }

    private function insertSchedule(int $loanId, string $date, float $balance = 5000): int
    {
        return DB::table('payment_schedules')->insertGetId([
            'loan_id' => $loanId,
            'date' => $date,
            'payable' => 1500,
            'principal' => 1350,
            'interest' => 150,
            'balance' => $balance,
        ]);
    }

    private function insertLoan(int $debtorId): int
    {
        return DB::table('loans')->insertGetId([
            'debtor_id' => $debtorId,
            'type' => 'daily',
            'principal' => 10000,
            'terms' => 30,
            'interest_rate' => 3,
            'start_date' => '2026-03-01',
            'end_date' => '2026-03-31',
            'status' => 'approved',
            'release_date' => '2026-03-01',
        ]);
    }

    private function insertDebtor(): int
    {
        return DB::table('debtors')->insertGetId([
            'fname' => 'Ana',
            'lname' => 'Reyes',
            'barangay' => 'Poblacion',
            'town' => 'Dauis',
            'province' => 'Bohol',
            'email' => 'ana@example.test',
            'cell_no' => '09000000001',
            'reference' => 'Leo Reyes',
            'reference_no' => '09000000002',
            'occupation' => 'Teacher',
            'credit_limit' => 30000,
        ]);
    }
}
