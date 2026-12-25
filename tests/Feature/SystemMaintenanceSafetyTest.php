<?php

namespace Tests\Feature;

use App\Filament\Pages\SystemMaintenance;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class SystemMaintenanceSafetyTest extends TestCase
{
    public function test_errors_500_view_renders_without_database_or_settings(): void
    {
        $html = view('errors.500')->render();

        $this->assertStringContainsString('Server Error 500', $html);
        $this->assertStringContainsString('Terjadi Kendala Teknis', $html);
        $this->assertStringContainsString('Muat Ulang Halaman', $html);
    }

    public function test_validate_cached_config_detects_mismatched_database_and_url(): void
    {
        $tmpPath = storage_path('app/_test_cached_config.php');

        try {
            File::put($tmpPath, '<?php return ' . var_export([
                'app' => ['url' => 'https://domainsekolah.sch.id'],
                'database' => [
                    'default' => 'mysql',
                    'connections' => [
                        'mysql' => [
                            'database' => 'db_sekolah',
                            'username' => 'root',
                        ],
                    ],
                ],
            ], true) . ';');

            $this->assertFalse(
                SystemMaintenance::validateCachedConfig(
                    $tmpPath,
                    'mysql',
                    'slbngrob_webdb',
                    'slbngrob_admin',
                    'https://slbngrobogan.sch.id'
                )
            );

            File::put($tmpPath, '<?php return ' . var_export([
                'app' => ['url' => 'https://slbngrobogan.sch.id'],
                'database' => [
                    'default' => 'mysql',
                    'connections' => [
                        'mysql' => [
                            'database' => 'slbngrob_webdb',
                            'username' => 'slbngrob_admin',
                        ],
                    ],
                ],
            ], true) . ';');

            $this->assertTrue(
                SystemMaintenance::validateCachedConfig(
                    $tmpPath,
                    'mysql',
                    'slbngrob_webdb',
                    'slbngrob_admin',
                    'https://slbngrobogan.sch.id'
                )
            );
        } finally {
            @unlink($tmpPath);
        }
    }

    public function test_optimize_cache_aborts_and_clears_cache_if_cached_config_mismatches(): void
    {
        $tmpCached = storage_path('app/_test_fake_config_cache.php');

        try {
            $page = new class($tmpCached) extends SystemMaintenance {
                public function __construct(protected string $path) {}
                protected function cachedConfigPath(): string
                {
                    return $this->path;
                }
            };

            Artisan::shouldReceive('call')->once()->with('config:cache')->andReturnUsing(function () use ($tmpCached) {
                File::put($tmpCached, '<?php return ' . var_export([
                    'app' => ['url' => 'https://domainsekolah.sch.id'],
                    'database' => [
                        'default' => 'mysql',
                        'connections' => [
                            'mysql' => ['database' => 'db_sekolah', 'username' => 'root'],
                        ],
                    ],
                ], true) . ';');

                return 0;
            });
            Artisan::shouldReceive('call')->once()->with('config:clear')->andReturnUsing(function () use ($tmpCached) {
                @unlink($tmpCached);
                return 0;
            });
            Artisan::shouldReceive('call')->with('route:cache')->never();
            Artisan::shouldReceive('call')->with('view:cache')->never();

            $page->optimizeCache();

            $this->assertFileDoesNotExist($tmpCached);
        } finally {
            @unlink($tmpCached);
        }
    }
}
