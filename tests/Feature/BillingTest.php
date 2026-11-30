<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use App\Services\ReportService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BillingTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->user = User::first();
    }

    private function entry(string $type, float $amount, string $date = '2026-11-10', string $account = 'Cash'): Transaction
    {
        return Transaction::create([
            'type' => $type,
            'date' => $date,
            'amount' => $amount,
            'category_id' => Category::where('type', $type)->first()->id,
            'account_id' => Account::where('name', $account)->first()->id,
        ]);
    }

    public function test_guests_are_redirected(): void
    {
        foreach (['/transactions', '/reports', '/reports/monthly', '/reports/ledger', '/categories', '/accounts'] as $url) {
            $this->get($url)->assertRedirect('/login');
        }
    }

    public function test_all_pages_render(): void
    {
        $this->entry('income', 1000);
        $this->entry('expense', 300);

        foreach (['/dashboard', '/transactions', '/transactions/create?type=income', '/transactions/create?type=expense', '/reports?from=2026-11-01&to=2026-11-30', '/reports/monthly?year=2026', '/reports/ledger?from=2026-11-01&to=2026-11-30', '/categories', '/accounts'] as $url) {
            $this->actingAs($this->user)->get($url)->assertOk();
        }
    }

    public function test_balance_combines_opening_balance_income_and_expense(): void
    {
        Account::where('name', 'Cash')->update(['opening_balance' => 500]);
        $this->entry('income', 1000);
        $this->entry('expense', 300);

        $this->assertSame(1200.0, Account::where('name', 'Cash')->first()->balance());
        $this->assertSame(1200.0, app(ReportService::class)->totalBalance());
    }

    public function test_ledger_running_balance_and_opening_from_prior_period(): void
    {
        $this->entry('income', 1000, '2026-10-15');
        $this->entry('income', 200, '2026-11-02');
        $this->entry('expense', 50, '2026-11-03');

        $ledger = app(ReportService::class)->ledger('2026-11-01', '2026-11-30', null);

        $this->assertSame(1000.0, $ledger['opening']);
        $this->assertSame(1150.0, $ledger['closing']);
        $this->assertSame([1200.0, 1150.0], $ledger['rows']->pluck('balance')->all());
    }

    public function test_monthly_report_groups_by_month(): void
    {
        $this->entry('income', 100, '2026-01-05');
        $this->entry('expense', 40, '2026-01-20');
        $this->entry('income', 70, '2026-03-01');

        $months = app(ReportService::class)->monthly(2026);

        $this->assertSame(60.0, $months[0]['net']);
        $this->assertSame(0.0, $months[1]['income']);
        $this->assertSame(70.0, $months[2]['income']);
    }

    public function test_store_validates_category_matches_type(): void
    {
        $incomeCategory = Category::where('type', 'income')->first();

        $this->actingAs($this->user)->post('/transactions', [
            'type' => 'expense',
            'date' => '2026-11-10',
            'amount' => 100,
            'category_id' => $incomeCategory->id,
            'account_id' => Account::first()->id,
        ])->assertSessionHasErrors('category_id');

        $this->assertDatabaseCount('transactions', 0);
    }

    public function test_create_update_delete_entry(): void
    {
        $category = Category::where('type', 'income')->first();

        $this->actingAs($this->user)->post('/transactions', [
            'type' => 'income',
            'date' => '2026-11-10',
            'amount' => '250.50',
            'category_id' => $category->id,
            'account_id' => Account::first()->id,
            'party' => 'Karim',
        ])->assertRedirect('/transactions');

        $t = Transaction::firstOrFail();
        $this->assertSame($this->user->id, $t->user_id);

        $this->actingAs($this->user)->put("/transactions/{$t->id}", [
            'type' => 'income', 'date' => '2026-11-11', 'amount' => 300,
            'category_id' => $category->id, 'account_id' => $t->account_id,
        ])->assertRedirect('/transactions');
        $this->assertSame('300.00', $t->fresh()->amount);

        $this->actingAs($this->user)->delete("/transactions/{$t->id}")->assertRedirect();
        $this->assertModelMissing($t);
    }

    public function test_used_category_and_account_cannot_be_deleted(): void
    {
        $t = $this->entry('income', 10);

        $this->actingAs($this->user)->delete("/categories/{$t->category_id}")->assertSessionHasErrors('category');
        $this->actingAs($this->user)->delete("/accounts/{$t->account_id}")->assertSessionHasErrors('account');
        $this->assertModelExists($t->category);
        $this->assertModelExists($t->account);
    }

    public function test_csv_export(): void
    {
        $this->entry('income', 100);

        $response = $this->actingAs($this->user)->get('/reports/ledger?from=2026-11-01&to=2026-11-30&export=csv');

        $response->assertOk()->assertDownload();
        $this->assertStringContainsString('Closing balance', $response->streamedContent());
    }

    public function test_ledger_account_filter_renders_as_html(): void
    {
        $this->actingAs($this->user)->get('/reports/ledger')
            ->assertSee('<select name="account_id"', false)
            ->assertDontSee('&lt;select', false);
    }

    public function test_category_report_lists_every_category_with_totals_per_mode(): void
    {
        $this->entry('income', 100, '2026-11-05');
        $this->entry('income', 50, '2026-02-05');
        $this->entry('expense', 30, '2026-11-06');

        $service = app(ReportService::class);

        $monthly = $service->categoryBreakdown('2026-11-01', '2026-11-30');
        $this->assertSame(100.0, $monthly['income']['sum']);
        $this->assertSame(1, $monthly['income']['count']);
        $this->assertSame(30.0, $monthly['expense']['sum']);
        $this->assertSame(Category::where('type', 'income')->count(), $monthly['income']['rows']->count());

        $all = $service->categoryBreakdown(null, null);
        $this->assertSame(150.0, $all['income']['sum']);

        $matrix = $service->categoryMonthly(2026);
        $row = $matrix['income']->firstWhere('total', 150.0);
        $this->assertSame([50.0, 100.0], [$row['months'][1], $row['months'][10]]);
    }

    public function test_category_report_pages_render_for_each_mode(): void
    {
        $this->entry('income', 100);

        foreach (['mode=monthly&year=2026&month=11', 'mode=yearly&year=2026', 'mode=all', 'mode=bogus'] as $query) {
            $this->actingAs($this->user)->get("/reports/categories?{$query}")->assertOk();
        }
    }
}
