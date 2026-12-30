<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Menjalankan migrasi saat server mulai. Di Postgres dipakai kunci, supaya
 * beberapa server yang mulai bersamaan tidak menjalankan migrasi berbarengan.
 */
class SiapkanDatabase extends Command
{
    protected $signature = 'simag:siapkan';

    protected $description = 'Siapkan tabel database SIMAG-BPN';

    public function handle(): int
    {
        if (DB::getDriverName() !== 'pgsql') {
            return $this->call('migrate', ['--force' => true]);
        }

        return DB::transaction(function () {
            DB::select('select pg_advisory_xact_lock(20261230)');

            return $this->call('migrate', ['--force' => true]);
        });
    }
}
