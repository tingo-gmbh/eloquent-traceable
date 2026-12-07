<?php

namespace Tingo\Traceable\Tests\Feature;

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
    public function createsFullSchema(): void
    {
        $this->assertTrue(Schema::hasColumn('traces', 'data'));
        $this->assertTrue(Schema::hasIndex('traces', ['traceable_type', 'traceable_id']));
    }
}
