<?php
namespace Tests\Unit;

use App\Services\OperationalDatabaseGuard;
use PHPUnit\Framework\TestCase;

final class OperationalDatabaseGuardTest extends TestCase
{
    public function test_database_environment_matrix(): void
    {
        $allowed = [
            'local|enterprise_bpm|0' => 'bayusuwardani',
            'testing|enterprise_bpm_test|0' => 'enterprise_bpm_test_user',
            'testing|enterprise_bpm_browser|1' => 'enterprise_bpm_browser_user',
        ];
        foreach (['local', 'testing', 'production'] as $env) {
            foreach (['enterprise_bpm', 'enterprise_bpm_browser', 'enterprise_bpm_test', 'other'] as $db) {
                foreach ([false, true] as $flag) {
                    $key = $env.'|'.$db.'|'.(int)$flag;
                    self::assertSame($allowed[$key] ?? null, OperationalDatabaseGuard::expectedRole($env, $db, $flag), $key);
                }
            }
        }
    }
}
