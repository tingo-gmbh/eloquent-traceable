<?php

namespace Tingo\Traceable\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Tingo\Traceable\Tests\Models\User;
use Tingo\Traceable\Tests\TestCase;

class CreateTraceTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    #[Group('default')]
    public function successfulWithLocale(): void
    {
        $user = User::factory()->create();
        $entity = $this->createTestEntity();
        $trace = $entity->createTrace($user, 'Creation', 'Has changed price of ' . $entity->name);
        $this->assertSame($trace->creator_name, $user->first_name . ' ' . $user->last_name);
    }

    #[Test]
    #[Group('default')]
    public function withData(): void
    {
        $user = User::factory()->create();
        $entity = $this->createTestEntity();
        $data = ['price' => ['old' => 25.5, 'new' => 20], 'tags' => ['a', 'b']];

        $trace = $entity->createTrace($user, 'Update', 'Price changed', $data);

        $this->assertSame($data, $trace->fresh()->data);
        $this->assertJson($trace->getRawOriginal('data'));
    }

    #[Test]
    #[Group('default')]
    public function withoutData(): void
    {
        $user = User::factory()->create();
        $entity = $this->createTestEntity();

        $trace = $entity->createTrace($user, 'Creation', 'Created');

        $this->assertNull($trace->fresh()->data);
    }

    #[Test]
    #[Group('default')]
    public function modelChangesDescription(): void
    {
        $entity = $this->createTestEntity();
        $this->assertSame('No changes', $entity->getModelChangesDescription());

        $entity->update(['name' => 'New name', 'price' => 20.50]);
        $this->assertSame('Changes: name=New name, price=20.5', $entity->getModelChangesDescription());
    }
}
