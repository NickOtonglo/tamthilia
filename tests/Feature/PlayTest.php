<?php

namespace Tests\Feature;

use Illuminate\Support\Str;
use App\Models\Play;
use App\Models\User;
use Database\Seeders\PlaySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class PlayTest extends TestCase
{
    use RefreshDatabase;

    public function test_plays_can_be_created(): void
    {
        $user = User::factory()->create();
        $play = Play::factory()->make(['user_id' => $user->id]);

        $this->actingAs($user);
        
        $response = $this->postJson('/api/plays', $play->toArray());

        $response->assertStatus(201)
                    ->assertJson([
                        'message' => 'Play created successfully',
                        'play' => $play->toArray(),
                    ]);

        $this->assertDatabaseHas('plays', $play->toArray());

    }

    public function test_plays_can_be_listed(): void
    {
        $user = User::factory()->create();
        Play::factory()->count(5)->create(['user_id' => $user->id]);

        $response = $this->getJson('/api/plays');

        $response->assertStatus(200);
    }

    public function test_plays_can_be_updated(): void
    {
        $user = User::factory()->create();
        $play = Play::factory()->create(['user_id' => $user->id]);

        $updatedData = [
            'name' => 'Updated Play Name',
            'collaboration' => 'open',
            'synopsis' => 'Updated synopsis.',
            'max_acts' => 3,
            'language' => 'en',
        ];
        $play->fill($updatedData);

        $response = $this->patchJson("/api/plays/{$play->slug}", $updatedData);

        $response->assertStatus(200)
                 ->assertJson([
                    'message' => 'Play updated successfully',
                    'play' => $play->toArray()
                 ]);

        $this->assertDatabaseHas('plays', $play->toArray());
    }

    public function test_plays_can_be_deleted(): void
    {
        $user = User::factory()->create();
        $play = Play::factory()->create(['user_id' => $user->id]);

        $response = $this->deleteJson('/api/plays/'.$play->slug);

        $response->assertStatus(200)
                 ->assertJson([
                    'message' => 'Play deleted successfully',
                 ]);


        $this->assertDatabaseMissing('plays', $play->toArray());
    }
}
