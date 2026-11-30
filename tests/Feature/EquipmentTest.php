<?php

namespace Tests\Feature;

use App\Models\Equipment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EquipmentTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_lists_only_records_owned_by_the_administrator(): void
    {
        $admin = User::factory()->admin()->create();
        $other = User::factory()->create();

        Equipment::factory()->for($admin)->create(['equipment_name' => 'My Carbon Paddle']);
        Equipment::factory()->for($other)->create(['equipment_name' => 'Someone Else Net']);

        $this->actingAs($admin)
            ->get(route('equipment.index'))
            ->assertOk()
            ->assertSee('My Carbon Paddle')
            ->assertDontSee('Someone Else Net');
    }

    public function test_create_and_edit_pages_are_available(): void
    {
        $admin = User::factory()->admin()->create();
        $equipment = Equipment::factory()->for($admin)->create(['equipment_name' => 'Grip Tape']);

        $this->actingAs($admin)->get(route('equipment.create'))->assertOk()->assertSee('Add equipment');
        $this->actingAs($admin)->get(route('equipment.edit', $equipment))->assertOk()->assertSee('Grip Tape');
        $this->actingAs($admin)->get(route('equipment.show', $equipment))->assertOk()->assertSee('Grip Tape');
    }

    public function test_valid_equipment_is_stored_with_the_authenticated_owner(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('equipment.store'), $this->payload(['equipment_name' => 'New Training Paddle']))
            ->assertRedirect(route('equipment.index'));

        $this->assertDatabaseHas('equipment', [
            'user_id' => $admin->id,
            'equipment_name' => 'New Training Paddle',
            'category' => 'paddles',
            'unit_price' => '1899.00',
            'availability_status' => 'available',
        ]);
    }

    public function test_invalid_submission_shows_errors_and_preserves_old_values(): void
    {
        $admin = User::factory()->admin()->create();

        $invalid = $this->payload([
            'equipment_name' => 'Keep This Name',
            'category' => 'shoes',
            'unit_price' => -5,
            'description' => 'Too short',
            'availability_status' => 'maybe',
        ]);

        $this->actingAs($admin)
            ->post(route('equipment.store'), $invalid)
            ->assertSessionHasErrors(['category', 'unit_price', 'description', 'availability_status'])
            ->assertSessionHasInput('equipment_name', 'Keep This Name')
            ->assertSessionHasInput('description', 'Too short');
    }

    public function test_equipment_can_be_updated_and_deleted(): void
    {
        $admin = User::factory()->admin()->create();
        $equipment = Equipment::factory()->for($admin)->create(['equipment_name' => 'Old Name']);

        $this->actingAs($admin)
            ->put(route('equipment.update', $equipment), $this->payload(['equipment_name' => 'Updated Name']))
            ->assertRedirect(route('equipment.show', $equipment));

        $this->assertDatabaseHas('equipment', ['id' => $equipment->id, 'equipment_name' => 'Updated Name']);

        $this->actingAs($admin)
            ->delete(route('equipment.destroy', $equipment))
            ->assertRedirect(route('equipment.index'));

        $this->assertDatabaseMissing('equipment', ['id' => $equipment->id]);
    }

    public function test_another_users_record_cannot_be_viewed_updated_or_deleted(): void
    {
        $admin = User::factory()->admin()->create();
        $other = User::factory()->create();
        $equipment = Equipment::factory()->for($other)->create();

        $this->actingAs($admin)->get(route('equipment.show', $equipment))->assertForbidden();
        $this->actingAs($admin)->get(route('equipment.edit', $equipment))->assertForbidden();
        $this->actingAs($admin)->put(route('equipment.update', $equipment), $this->payload())->assertForbidden();
        $this->actingAs($admin)->delete(route('equipment.destroy', $equipment))->assertForbidden();
    }

    public function test_delete_controls_ask_for_confirmation(): void
    {
        $admin = User::factory()->admin()->create();
        Equipment::factory()->for($admin)->create(['equipment_name' => 'Confirm Delete paddle']);

        $this->actingAs($admin)
            ->get(route('equipment.index'))
            ->assertSee('onsubmit="return confirm(', false);
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function payload(array $overrides = []): array
    {
        return array_merge([
            'equipment_name' => 'Test Paddle',
            'category' => 'paddles',
            'unit_price' => 1899,
            'description' => 'Carbon face with a polymer honeycomb core and cushioned grip.',
            'availability_status' => 'available',
        ], $overrides);
    }
}
