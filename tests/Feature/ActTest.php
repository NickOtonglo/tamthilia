<?php

namespace Tests\Feature;

use App\Models\Act;
use App\Models\Play;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ActTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_play_acts_can_be_retrieved(): void
    {
        $user = User::factory()->create();
        $play = Play::factory()->create(['user_id' => $user->id]);
        $acts = Act::factory()->count(3)->create(['play_id' => $play->id]);

        $response = $this->getJson('api/plays/' . $play->slug . '/acts');

        $response->assertStatus(200)
                    ->assertJsonCount(3, 'acts')
                    ->assertJsonStructure([
                        'acts' => [
                            '*' => [
                                'id',
                                'title',
                                'slug',
                                'description',
                                'length',
                                'play_id',
                                'created_at',
                                'updated_at',
                            ],
                        ],
                    ]);

        foreach ($acts as $act) {
            $this->assertDatabaseHas('acts', $act->toArray());
        }
    }

    public function test_act_can_be_created(): void
    {
        $user = User::factory()->create();
        $play = Play::factory()->create(['user_id' => $user->id]);
        $act = Act::factory()->make(['play_id' => $play->id]);

        $this->actingAs($user);

        $response = $this->postJson('api/plays/'.$play->slug.'/acts', $act->toArray());

        $response->assertStatus(201)
                 ->assertJson([
                     'message' => 'Act created successfully',
                     'act' => $act->toArray(),
                 ]);

        $this->assertDatabaseHas('acts', $act->toArray());
    }

    public function test_act_can_be_retrieved(): void
    {
        $user = User::factory()->create();
        $play = Play::factory()->create(['user_id' => $user->id]);
        $act = Act::factory()->create(['play_id' => $play->id]);

        $response = $this->getJson('api/plays/' . $play->slug . '/acts/' . $act->slug);

        $response->assertStatus(200)
                    ->assertJson($act->toArray());

        $this->assertDatabaseHas('acts', $act->toArray());
    }

    public function test_act_cannot_be_retrieved_due_to_invalid_slug(): void
    {
        $user = User::factory()->create();
        $play = Play::factory()->create(['user_id' => $user->id]);
        $act = Act::factory()->create(['play_id' => $play->id]);

        $response = $this->getJson('api/plays/' . $play->slug . '/acts/' . 'non-existent-slug');

        $response->assertStatus(404);
    }

    public function test_act_cannot_be_retrieved_for_unrelated_play(): void
    {
        $user = User::factory()->create();
        $play1 = Play::factory()->create(['user_id' => $user->id]);
        $play2 = Play::factory()->create(['user_id' => $user->id]);
        $act = Act::factory()->create(['play_id' => $play1->id]);

        $response = $this->getJson('api/plays/' . $play2->slug . '/acts/' . $act->slug);

        $response->assertStatus(404);

        $this->assertDatabaseHas('acts', $act->toArray())
            ->assertDatabaseHas('plays', $play1->toArray());
    }

    public function test_act_can_be_updated(): void
    {
        $user = User::factory()->create();
        $play = Play::factory()->create(['user_id' => $user->id]);
        $act = Act::factory()->create(['play_id' => $play->id]);

        $updatedData = [
            'title' => 'Updated Title',
            'description' => 'Updated description.',
            'length' => 120,
        ];
        $act->fill($updatedData);

        $response = $this->patchJson('api/plays/' . $play->slug . '/acts/' . $act->slug, $updatedData);

        $response->assertStatus(200)
                    ->assertJson([
                        'message' => 'Act updated successfully',
                        'act' => $act->toArray(),
                    ]);

        $this->assertDatabaseHas('acts', $act->toArray());
    }

    public function test_act_can_be_destroyed(): void
    {
        $user = User::factory()->create();
        $play = Play::factory()->create(['user_id' => $user->id]);
        $act = Act::factory()->create(['play_id' => $play->id]);

        $response = $this->deleteJson('api/plays/'.$play->slug.'/acts/'.$act->slug);

        $response->assertStatus(200)
                ->assertJson([
                    'message' => 'Act deleted successfully',
                ]);

        $this->assertDatabaseMissing('acts', $act->toArray());
    } 
}
