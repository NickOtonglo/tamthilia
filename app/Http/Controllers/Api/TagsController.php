<?php

namespace App\Http\Controllers\Api;

use Illuminate\Support\Str;
use App\Http\Controllers\Controller;
use App\Models\Tag;
use Illuminate\Http\Request;

class TagsController extends Controller
{
    public function index()
    {
        $tags = Tag::orderBy('name', 'asc')->get();
        return response()->json($tags);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string'
        ]);

        $tagsRequest = explode(',', $request->name);
        $tags = [];

        foreach ($tagsRequest as $item)
        {
            $tag = Str::slug(trim($item), '-');
            array_push($tags, trim($item));

            if (!Tag::where('name', $tag)->exists())
            {
                Tag::create([
                    'name' => $tag,
                ]);
            }
            else
            {
                return response()->json([
                    'message' => 'Tag "'.$tag.'" already exists.',
                    'errors' => [
                        'name' => [
                            'Tag "'.$tag.'" already exists',
                        ]
                    ]
                ], 422);
            }
        }
        
        $response = response()->json([
            'message' => 'Tag(s) created successfully.',
            'tags' => $tags,
        ], 201);
        
        return $response;
    }

    public function update(Request $request, Tag $tag)
    {
        $validatedData = $request->validate([
            'name' => 'required|string'
        ]);

        if (!Tag::where('name', $request->name)->exists())
        {
            $newTag = Str::slug(trim($request->name), '-');
            $tag->update($validatedData);
            $tag->refresh();

            return response()->json([
                'message' => 'Tag updated successfully.',
                'tag' => $tag
            ], 200);
        }
    }

    public function destroy(Tag $tag)
    {
        $tag->roles()->detach();
        $tag->delete();
        return response()->json([
            'message' => 'Tag deleted successfully.',
        ], 200);
    }
}
