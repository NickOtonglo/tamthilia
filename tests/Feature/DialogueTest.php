<?php

namespace Tests\Feature;

use App\Models\Act;
use App\Models\Dialogue;
use App\Models\Play;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class DialogueTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function test_act_dialogues_can_be_retrieved(): void
    {
        $user = User::factory()->create();
        $play = Play::factory()->create(['user_id' => $user->id]);
        $act = Act::factory()->create(['play_id' => $play->id]);
        $dialogues = Dialogue::factory()->count(3)->create(['act_id' => $act->id, 'user_id' => $user->id]);

        $response = $this->getJson('api/plays/'.$play->slug.'/acts/'.$act->slug.'/dialogues');

        $response->assertStatus(200)
                ->assertJsonCount(3, 'dialogues')
                ->assertJsonStructure([
                    'dialogues' => [
                        '*' => [
                            'id', 
                            'text', 
                            'user_id', 
                            'act_id', 
                            'created_at', 
                            'updated_at', 
                        ],
                    ],
                ]);

        foreach ($dialogues as $dialogue)
        {
            $this->assertDatabaseHas('dialogues', $dialogue->toArray());
        }
    }

    public function test_dialogue_can_be_created(): void
    {
        $user = User::factory()->create();
        $play = Play::factory()->create(['user_id' => $user->id]);
        $act = Act::factory()->create(['play_id' => $play->id]);
        $dialogue = Dialogue::factory()->make(['act_id' => $act->id, 'user_id' => $user->id]);

        $this->actingAs($user);

        $response = $this->postJson('api/plays/'.$play->slug.'/acts/'.$act->slug.'/dialogues', $dialogue->toArray());

        $response->assertStatus(201)
                ->assertJson([
                    'message' => 'dialogue created successfully',
                    'dialogue' => $dialogue->toArray(),
                ]);
        $this->assertDatabaseHas('dialogues', $dialogue->toArray());
    }

    public function test_dialogue_can_be_updated(): void
    {
        $user = User::factory()->create();
        $play = Play::factory()->create(['user_id' => $user->id]);
        $act = Act::factory()->create(['play_id' => $play->id]);
        $dialogue = Dialogue::factory()->create(['user_id' => $user->id, 'act_id' => $act->id]);

        $updatedData = [
            'text' => 'Updated text is this one.'
        ];

        $dialogue->fill($updatedData);

        $response = $this->patchJson('api/plays/'.$play->slug.'/acts/'.$act->slug.'/dialogues/'.$dialogue->id, $updatedData);

        $response->assertStatus(200)
                ->assertJson([
                    'message' => 'Dialogue updated successfully',
                    'dialogue' => $dialogue->toArray(),
                ]);

        $this->assertDatabaseHas('dialogues', $dialogue->toArray());
    }

    public function test_dialogue_cannot_be_updated_due_to_unrelated_act(): void
    {
        $user = User::factory()->create();
        $play = Play::factory()->create(['user_id' => $user->id]);
        $acts = Act::factory()->count(2)->create(['play_id' => $play->id]);
        $dialogue = Dialogue::factory()->create(['user_id' => $user->id, 'act_id' => $acts[0]->id]);

        $updatedData = [
            'text' => 'Updated text is this one.'
        ];

        $dialogue->fill($updatedData);

        $response = $this->patchJson('api/plays/'.$play->slug.'/acts/'.$acts[1]->slug.'/dialogues/'.$dialogue->id, $updatedData);

        $response->assertStatus(404);

        $this->assertDatabaseHas('dialogues', [
            'id' => $dialogue->id
        ])
            ->assertDatabaseHas('acts', $acts[1]->toArray());
    }

    public function test_dialogue_can_be_destroyed(): void
    {
        $user = User::factory()->create();
        $play = Play::factory()->create(['user_id' => $user->id]);
        $act = Act::factory()->create(['play_id' => $play->id]);
        $dialogue = Dialogue::factory()->create(['user_id' => $user->id, 'act_id' => $act->id]);

        $response = $this->deleteJson('api/plays/'.$play->slug.'/acts/'.$act->slug.'/dialogues/'.$dialogue->id);

        $response->assertStatus(200)
                ->assertJson([
                    'message' => 'Dialogue deleted successfully',
                ]);
        $this->assertDatabaseMissing('dialogues', $dialogue->toArray());
    }
}
