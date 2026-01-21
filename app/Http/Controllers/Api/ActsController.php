<?php

namespace App\Http\Controllers\Api;

use Illuminate\Support\Str;
use App\Http\Controllers\Controller;
use App\Models\Act;
use App\Models\Play;
use Illuminate\Http\Request;

class ActsController extends Controller
{
    public function index(Play $play)
    {
        $acts = $play->acts;
        
        return response()->json(['acts' => $acts], 200);
    }

    public function store(Play $play, Request $request)
    {
        $slug = Str::slug($request->title);
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'length' => 'required|integer|min:1',
        ]);

        $data = new Act();
        $data->title = $request->title;
        $data->description = $request->description;
        $data->length = $request->length;
        $data->play_id = $play->id;

        try {
            $data->slug = $slug;
            $data->save();
        } catch (\Exception $e) {
            $data->slug = $slug . '-' . time();
            $data->save();
        }

        return response()->json([
            'message' => 'Act created successfully',
            'act' => $data,
        ], 201);
    }

    public function show(Play $play, Act $act)
    {
        if ($act->play->id == $play->id)
        {
            return response()->json($act, 200);
        }
        return response()->json(['message' => 'Act not found for this play'], 404);
    }

    public function update(Play $play, Act $act, Request $request)
    {
        if ($act->play->id == $play->id)
        {
            $validatedData = $request->validate([
                'title' => 'required|string|max:255',
                'description' => 'nullable|string',
                'length' => 'required|integer|min:1',
            ]);

            Act::where('id', $act->id)->update($validatedData);
            $act->refresh();

            return response()->json([
                'message' => 'Act updated successfully',
                'act' => $act,
            ], 200);
        }
        return response()->json(['message' => 'Act not found for this play'], 404);
    }
    
    public function destroy(Play $play, Act $act)
    {
        if ($act->play->id == $play->id) {
            $act->delete();

            return response()->json([
                'message' => 'Act deleted successfully',
            ], 200);
        }
        return response()->json(['message' => 'Act not found for this play'], 404);
    }
}
