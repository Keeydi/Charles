<?php

namespace Tests\Feature\Feature;

use App\Models\Parishioner;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ParishionerProfileMiddleNameTest extends TestCase
{
    use RefreshDatabase;

    public function test_parishioner_can_have_middle_name(): void
    {
        $parishioner = Parishioner::factory()->create([
            'first_name' => 'Juan',
            'middle_name' => 'Carlos',
            'last_name' => 'Dela Cruz',
        ]);

        $this->assertEquals('Juan', $parishioner->first_name);
        $this->assertEquals('Carlos', $parishioner->middle_name);
        $this->assertEquals('Dela Cruz', $parishioner->last_name);
    }

    public function test_parishioner_middle_name_can_be_null(): void
    {
        $parishioner = Parishioner::factory()->create([
            'first_name' => 'Maria',
            'middle_name' => null,
            'last_name' => 'Santos',
        ]);

        $this->assertNull($parishioner->middle_name);
    }

    public function test_full_name_includes_middle_name(): void
    {
        $parishioner = Parishioner::factory()->create([
            'first_name' => 'Juan',
            'middle_name' => 'Carlos',
            'last_name' => 'Dela Cruz',
        ]);

        $this->assertEquals('Juan Carlos Dela Cruz', $parishioner->full_name);
    }

    public function test_full_name_without_middle_name(): void
    {
        $parishioner = Parishioner::factory()->create([
            'first_name' => 'Maria',
            'middle_name' => null,
            'last_name' => 'Santos',
        ]);

        $this->assertEquals('Maria Santos', $parishioner->full_name);
    }

    public function test_parishioner_middle_name_is_fillable(): void
    {
        $parishioner = Parishioner::factory()->create([
            'first_name' => 'Jose',
            'last_name' => 'Rizal',
        ]);

        $parishioner->update([
            'middle_name' => 'Protacio',
        ]);

        $this->assertEquals('Jose Protacio Rizal', $parishioner->full_name);
        $this->assertDatabaseHas('parishioners', [
            'id' => $parishioner->id,
            'first_name' => 'Jose',
            'middle_name' => 'Protacio',
            'last_name' => 'Rizal',
        ]);
    }

    public function test_parishioner_middle_name_can_be_updated_to_null(): void
    {
        $parishioner = Parishioner::factory()->create([
            'first_name' => 'Juan',
            'middle_name' => 'Carlos',
            'last_name' => 'Dela Cruz',
        ]);

        $parishioner->update([
            'middle_name' => null,
        ]);

        $this->assertNull($parishioner->middle_name);
        $this->assertEquals('Juan Dela Cruz', $parishioner->full_name);
    }

    public function test_parishioner_middle_name_max_length(): void
    {
        $parishioner = Parishioner::factory()->create([
            'first_name' => 'Juan',
            'middle_name' => str_repeat('A', 255),
            'last_name' => 'Dela Cruz',
        ]);

        $this->assertEquals(255, strlen($parishioner->middle_name));
    }
}
