<?php

namespace Tests\Feature;

use App\Models\Tag;
use Illuminate\Support\Str;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class TagTest extends TestCase
{
    use RefreshDatabase;
    /**
     * A basic feature test example.
     */
    // public function test_tags_can_be_created(): void
    // {
    //     $tags = Tag::factory()->count(3)->make();

    //     foreach ($tags as $tag)
    //     {
    //         $response = $this->postJson('/api/tags', ['name' => $tag->name]);
    
    //         $response->assertStatus(201)
    //                     ->assertJson([
    //                         'message' => 'Tag(s) created successfully.',
    //                         'tags' => $tag->toArray(),
    //                     ]);
    //     }

    //     $this->assertDatabaseHas('tags', [
    //         'name' => Str::slug($tag->name, '-'),
    //     ]);
    // }

    public function test_tags_can_be_created(): void
    {
        // Create an instance but don't persist to DB so the API call creates it.
        $tags = Tag::factory()->count(3)->make();

        foreach ($tags as $tag)
        {
            $response = $this->postJson('/api/tags', ['name' => $tag->name]);
    
            $response->assertStatus(201)
                    ->assertJsonFragment([
                        'message' => 'Tag(s) created successfully.',
                    ]);
    
            // The controller normalises names to a slug when storing.
            $this->assertDatabaseHas('tags', [
                'name' => Str::slug($tag->name, '-'),
            ]);
        }
    }

    public function test_tags_can_be_updated(): void
    {
        $tag = Tag::factory()->create();

        $newName = 'updated-tag-name';

        $response = $this->patchJson('/api/tags/'.$tag->name, ['name' => $newName]);
        $tag->name = $newName;

        $response->assertStatus(200)
                    ->assertJson([
                        'message' => 'Tag updated successfully.',
                        'tag' => $tag->toArray(),
                    ]);

        $this->assertDatabaseHas('tags', [
            'name' => $newName,
        ]);
    }

    public function test_tags_can_be_listed(): void
    {
        $tags = Tag::factory()->count(5)->create();

        $response = $this->getJson('/api/tags');

        $response->assertStatus(200)
                 ->assertJsonCount(5);
    }

    public function test_tags_can_be_deleted(): void
    {
        $tag = Tag::factory()->create();

        $response = $this->deleteJson('/api/tags/'.$tag->name);
        $response->assertStatus(200)
                 ->assertJson([
                    'message' => 'Tag deleted successfully.',
                 ]);

        $this->assertDatabaseMissing('tags', $tag->toArray());
    }
}
