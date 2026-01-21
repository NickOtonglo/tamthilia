<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Act;
use App\Models\Dialogue;
use App\Models\Play;
use App\Models\User;
use Illuminate\Http\Request;

class DialoguesController extends Controller
{
    public function index (Play $play, Act $act)
    {
        if ($act->play == $play)
        {
            $dialogues = $act->dialogues;

            return response()->json(['dialogues' => $dialogues], 200);
        }
        return response()->json(['message' => 'Act not found for this play'], 404);
    }

    public function store (Play $play, Act $act, Request $request)
    {
        if ($act->play == $play)
        {
            $request->validate([
                'text' => 'required|string'
            ]);
    
            $data = new Dialogue();
            $data->text = $request->text;
            $data->user_id = auth()->user()->id;
            $data->act_id = $act->id;
            $data->save();

            return response()->json([
                'message' => 'dialogue created successfully',
                'dialogue' => $data
            ], 201);
        }
        return response()->json(['message' => 'Act not found for this play'], 404);
    }

    public function update(Play $play, Act $act, Dialogue $dialogue, Request $request)
    {
        if ($act->play->id == $play->id &&$dialogue->act->id == $act->id)
        {
            $validatedData = $request->validate([
                'text' => 'required|string'
            ]);

            Dialogue::where('id', $dialogue->id)->update($validatedData);
            $dialogue->refresh();

            return response()->json([
                'message' => 'Dialogue updated successfully',
                'dialogue' => $dialogue,
            ], 200);
        }
        return response()->json(['message' => 'Act not found for this play'], 404);
    }

    public function destroy(Play $play, Act $act, Dialogue $dialogue)
    {
        if ($act->play->id == $play->id && $dialogue->act->id == $act->id)
        {
            $dialogue->delete();

            return response()->json([
                'message' => 'Dialogue deleted successfully',
            ], 200);
        }
        return response()->json(['message' => 'Act not found for this play'], 404);
    }
}
