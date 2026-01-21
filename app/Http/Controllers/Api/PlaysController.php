<?php

namespace App\Http\Controllers\Api;

use Illuminate\Support\Str;
use App\Http\Controllers\Controller;
use App\Models\Play;
use App\Models\User;
use Illuminate\Http\Request;

class PlaysController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $plays = Play::orderBy('created_at', 'desc')->get();
        return response()->json($plays);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $slug = Str::slug($request->name);
        $request->validate([
            'name' => 'required|string|max:255',
            'collaboration' => 'required|in:open,closed',
            'synopsis' => 'nullable|string',
            'max_acts' => 'required|integer|min:1|max:4',
            'language' => 'required|in:en,fr,es,de',
        ]);

        $data = new Play;
        $data->name = $request->name;
        $data->collaboration = $request->collaboration;
        $data->synopsis = $request->synopsis;
        $data->max_acts = $request->max_acts;
        $data->language = $request->language;
        $data->user_id = auth()->user()->id;
        // $data->user_id = User::pluck('id')->random(); // Assuming the user ID is set to 1 for now, Sanctum is yet to be set up.

        try {
            $data->slug = $slug;
            $data->save();
        } catch (\Exception $e) {
            $data->slug = $slug.'-'.time();
            $data->save();
        }

        return response()->json([
            'message' => 'Play created successfully',
            'play' => $data,
        ], 201);

    }

    /**
     * Display the specified resource.
     */
    public function show(Play $play)
    {
        return response()->json($play, 200);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Play $play)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'collaboration' => 'required|in:open,closed',
            'synopsis' => 'nullable|string',
            'max_acts' => 'required|integer|min:1|max:4',
            'language' => 'required|in:en,fr,es,de',
        ]);
        
        Play::where('id', $play->id)->update($validatedData);
        $play->refresh();

        return response()->json([
            'message' => 'Play updated successfully',
            'play' => $play,
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Play $play)
    {
        $play->delete();

        return response()->json([
            'message' => 'Play deleted successfully',
        ], 200);
    }
}
