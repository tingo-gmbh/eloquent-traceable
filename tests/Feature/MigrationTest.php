<?php

namespace Tingo\Traceable\Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Tingo\Traceable\Tests\Models\User;
use Tingo\Traceable\Tests\TestCase;

class MigrationTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    #[Group('default')]
    public function freshInstallCreatesFullSchema(): void
    {
        $this->assertFullSchema();
    }

    #[Test]
    #[Group('default')]
    public function runningTwiceIsANoOp(): void
    {
        $this->migration()->up();

        $this->assertFullSchema();
    }

    #[Test]
    #[Group('default')]
    public function upgradesTableFromBeforeV110(): void
    {
        $this->createLegacyTable();

        $this->migration()->up();

        $this->assertFullSchema();
        $entity = $this->createTestEntity();
        $trace = $entity->createTrace(User::factory()->create(), 'Update', 'Price changed', ['price' => 20]);
        $this->assertSame(['price' => 20], $trace->fresh()->data);
    }

    #[Test]
    #[Group('default')]
    public function upgradesTableFromV110(): void
    {
        $this->createLegacyTable();
        Schema::table('traces', function (Blueprint $table) {
            $table->json('data')->nullable();
        });

        $this->migration()->up();

        $this->assertFullSchema();
    }

    #[Test]
    #[Group('default')]
    public function upgradeKeepsExistingTraces(): void
    {
        $this->createLegacyTable();
        $entity = $this->createTestEntity();
        $entity->traces()->getRelated()->newQuery()->insert([
            'traceable_id' => $entity->id,
            'traceable_type' => $entity->getMorphClass(),
            'title' => 'Old',
            'description' => 'Old trace',
            'creator_email' => 'old@example.com',
            'creator_name' => 'Old',
        ]);

        $this->migration()->up();

        $this->assertSame(1, $entity->traces()->count());
    }

    /**
     * Replace the traces table with the schema of 2023_01_09_080439_create_traces_table.
     */
    private function createLegacyTable(): void
    {
        Schema::drop('traces');
        Schema::create('traces', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->unsignedBigInteger('traceable_id');
            $table->string('traceable_type');
            $table->string('title', 100);
            $table->string('description', 255);
            $table->string('creator_email', 100);
            $table->string('creator_name', 100);
        });
    }

    private function assertFullSchema(): void
    {
        $this->assertTrue(Schema::hasColumn('traces', 'data'));
        $this->assertTrue(Schema::hasIndex('traces', ['traceable_type', 'traceable_id']));
    }

    private function migration(): object
    {
        return require __DIR__ . '/../../database/migrations/2026_12_07_000000_create_traces_table.php';
    }
}
