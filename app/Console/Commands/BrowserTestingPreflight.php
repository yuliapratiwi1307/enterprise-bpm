<?php

namespace App\Console\Commands;

use App\Services\BrowserTestingRuntimeGuard;
use Illuminate\Console\Command;
use Throwable;

class BrowserTestingPreflight extends Command
{
    protected $signature = 'browser-testing:preflight';

    protected $description = 'Verify isolated browser testing runtime before starting the test server.';

    public function handle(BrowserTestingRuntimeGuard $guard): int
    {
        try {
            $guard->verify();
        } catch (Throwable $exception) {
            $this->components->error('Browser testing preflight failed; no application request should be served.');

            $diagnostic = match ($exception->getMessage()) {
                'Browser testing guard is not explicitly enabled for the testing environment.' => 'Guard atau APP_ENV testing belum aktif.',
                'Browser testing runtime configuration is not isolated to enterprise_bpm_browser.' => 'Konfigurasi Laravel belum memenuhi aturan isolasi browser.',
                'Browser testing database identity or least-privilege role properties failed verification.' => 'Identitas atau atribut role PostgreSQL tidak memenuhi kebijakan browser.',
                default => 'Jenis galat: '.get_class($exception).' | kode: '.(
                    preg_match('/^[A-Z0-9]{1,8}$/D', (string) $exception->getCode())
                        ? $exception->getCode()
                        : 'tidak tersedia'
                ),
            };
            $this->components->error($diagnostic);

            return self::FAILURE;
        }

        $this->components->info('Browser testing preflight passed for enterprise_bpm_browser.');

        return self::SUCCESS;
    }
}
