
<?php

use App\Models\DarajaTransaction;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');


/*
|--------------------------------------------------------------------------
| Daraja B2C Stale Transaction Monitor
|--------------------------------------------------------------------------
|
| Transactions without a completed Safaricom callback after 60 seconds
| are marked failed for operational visibility.
|
| IMPORTANT:
| This does NOT confirm that Safaricom failed to pay the customer.
| Reconcile the transaction before allowing another disbursement.
|
*/

Artisan::command('daraja:fail-stale-b2c {--seconds=60} {--dry-run}', function () {

    $seconds = max(60, (int) $this->option('seconds'));
    $cutoff = now()->subSeconds($seconds);
    $dryRun = (bool) $this->option('dry-run');

    $transactions = DarajaTransaction::query()
        ->where('transaction_type', 'b2c')
        ->where('direction', 'outgoing')
        ->where('status', 'processing')
        ->whereNull('loan_finalized_at')
        ->where('updated_at', '<=', $cutoff)
        ->orderBy('id')
        ->get();

    if ($transactions->isEmpty()) {
        $this->info('No stale B2C transactions found.');
        return;
    }

    $updated = 0;

    foreach ($transactions as $transaction) {

        $changed = DB::transaction(function () use ($transaction, $cutoff, $dryRun, $seconds) {

            $locked = DarajaTransaction::query()
                ->whereKey($transaction->id)
                ->lockForUpdate()
                ->first();

            if (!$locked) {
                return false;
            }

            // Recheck status after acquiring the database lock.
            if (
                $locked->transaction_type !== 'b2c' ||
                $locked->direction !== 'outgoing' ||
                $locked->status !== 'processing' ||
                $locked->loan_finalized_at !== null ||
                !$locked->updated_at ||
                $locked->updated_at->gt($cutoff)
            ) {
                return false;
            }

            if ($dryRun) {
                return true;
            }

            $locked->update([
                'status' => 'failed',
                'result_description' =>
                    "No completed Safaricom B2C result received within {$seconds} seconds. "
                    . 'Payment outcome is UNCONFIRMED. This is a timeout-generated failure, '
                    . 'not a confirmed Safaricom rejection. Reconcile with Safaricom '
                    . 'before permitting another disbursement.',
            ]);

            return true;
        });

        if ($changed) {
            $updated++;

            $this->line(
                "B2C transaction #{$transaction->id}: "
                . ($dryRun
                    ? 'would be marked failed'
                    : 'marked failed - reconciliation required')
            );
        }
    }

    $this->info(
        $dryRun
            ? "Dry run complete. {$updated} transaction(s) would be marked failed."
            : "Monitoring complete. {$updated} transaction(s) marked failed."
    );

})->purpose('Mark stale B2C transactions failed pending Safaricom reconciliation');


/*
|--------------------------------------------------------------------------
| Schedule
|--------------------------------------------------------------------------
*/

Schedule::command('daraja:fail-stale-b2c')
    ->everyMinute()
    ->withoutOverlapping();
