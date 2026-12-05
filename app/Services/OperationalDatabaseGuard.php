<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

final class OperationalDatabaseGuard
{
    public static function expectedRole(string $environment, string $database, bool $browserGuard): ?string
    {
        return match (true) {
            $environment === 'local' && $database === 'enterprise_bpm' && !$browserGuard => 'bayusuwardani',
            $environment === 'testing' && $database === 'enterprise_bpm_test' && !$browserGuard => 'enterprise_bpm_test_user',
            $environment === 'testing' && $database === 'enterprise_bpm_browser' && $browserGuard => 'enterprise_bpm_browser_user',
            default => null,
        };
    }

    public static function allows(): bool
    {
        if (config('database.default') !== 'pgsql') return false;
        $connection = DB::connection('pgsql');
        if ($connection->getDriverName() !== 'pgsql') return false;
        $browser = app(BrowserTestingRuntimeGuard::class);
        $enabled = $browser->isExplicitlyEnabled();
        $database = $connection->getDatabaseName();
        $role = self::expectedRole(app()->environment(), $database, $enabled);
        if ($role === null || $connection->getConfig('username') !== $role) return false;
        $identity = $connection->selectOne('SELECT current_database() AS db, current_user AS role, session_user AS login_role');
        if ($identity->db !== $database || $identity->role !== $role || $identity->login_role !== $role) return false;
        if ($enabled) $browser->verify();
        return true;
    }
}
