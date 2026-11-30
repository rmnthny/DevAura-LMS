<?php

namespace Tests\Feature;

use App\Models\BorrowTransaction;
use App\Models\User;
use App\Support\LibraryClock;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class LibraryClockBoundaryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_library_dates_follow_manila_after_midnight_while_utc_is_still_the_previous_day(): void
    {
        $this->travelTo(Carbon::parse('2026-11-30 00:10:00', 'Asia/Manila')->utc());
        $this->assertSame('2026-11-29', now('UTC')->toDateString());
        $this->assertSame('2026-11-30', LibraryClock::date());
        $this->assertSame('Asia/Manila', LibraryClock::timezone());

        $loan = BorrowTransaction::factory()->create([
            'borrow_date' => '2026-11-26', 'due_date' => '2026-11-29', 'transaction_status' => 'Borrowed',
        ]);
        $member = User::findOrFail($loan->borrower_id);

        $this->actingAs($member)->get(route('history.index'))->assertOk()->assertViewHas('today', '2026-11-30');
        $this->get(route('dashboard.index'))->assertOk()
            ->assertViewHas('personal', ['My open loans' => 1, 'My overdue loans' => 1]);

        $this->actingAs($this->headLibrarian())->get(route('attendance.index'))->assertOk()
            ->assertViewHas('date', '2026-11-30')->assertViewHas('timezone', 'Asia/Manila');
    }

    public function test_a_loan_due_today_in_manila_is_not_yet_overdue_just_before_midnight(): void
    {
        $this->travelTo(Carbon::parse('2026-11-29 23:55:00', 'Asia/Manila')->utc());
        $loan = BorrowTransaction::factory()->create([
            'borrow_date' => '2026-11-26', 'due_date' => '2026-11-29', 'transaction_status' => 'Borrowed',
        ]);

        $this->actingAs(User::findOrFail($loan->borrower_id))->get(route('dashboard.index'))->assertOk()
            ->assertViewHas('personal', ['My open loans' => 1, 'My overdue loans' => 0]);
    }
}
