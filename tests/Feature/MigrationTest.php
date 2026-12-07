<?php

namespace Tingo\Traceable\Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Tingo\Traceable\Tests\TestCase;

class MigrationTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    #[Group('default')]
    public function freshInstallHasFullSchema(): void
    {
        $this->assertTrue(Schema::hasColumn('traces', 'data'));
        $this->assertTrue(Schema::hasIndex('traces', ['traceable_type', 'traceable_id']));
    }

    #[Test]
    #[Group('default')]
    public function upgradeMigrationsAreNoOpsOnFreshInstall(): void
    {
        $this->runUpgradeMigrations();

        $this->assertTrue(Schema::hasColumn('traces', 'data'));
        $this->assertTrue(Schema::hasIndex('traces', ['traceable_type', 'traceable_id']));
    }

    #[Test]
    #[Group('default')]
    public function upgradeMigrationsUpgradeLegacySchema(): void
    {
        // Schema as created before v1.1.0: no data column, no index.
        Schema::table('traces', function (Blueprint $table) {
            $table->dropIndex(['traceable_type', 'traceable_id']);
        });
        Schema::table('traces', function (Blueprint $table) {
            $table->dropColumn('data');
        });
        $this->assertFalse(Schema::hasColumn('traces', 'data'));
        $this->assertFalse(Schema::hasIndex('traces', ['traceable_type', 'traceable_id']));

        $this->runUpgradeMigrations();

        $this->assertTrue(Schema::hasColumn('traces', 'data'));
        $this->assertTrue(Schema::hasIndex('traces', ['traceable_type', 'traceable_id']));
    }

    private function runUpgradeMigrations(): void
    {
        foreach ([
            '2026_12_03_000000_add_data_to_traces_table.php',
            '2026_12_07_000000_add_traceable_index_to_traces_table.php',
        ] as $file) {
            (require __DIR__ . '/../../database/migrations/' . $file)->up();
        }
    }
}
