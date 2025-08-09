<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Room::all());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $validated = $request->validate([
            'name' => 'required|string',
            'capacity' => 'required|integer',
            'facilities' => 'nullable|string',
        ]);

        $room = Room::create($validated);

        return response()->json($room, 201);
    }

    public function show(Room $room)
{
    return response()->json($room);
}

public function update(Request $request, Room $room)
{
    $validated = $request->validate([
        'name' => 'sometimes|required|string',
        'capacity' => 'sometimes|required|integer',
        'facilities' => 'nullable|string',
    ]);

    $room->update($validated);

    return response()->json($room);
}

public function destroy(Room $room)
{
    $room->delete();

    return response()->json(['message' => 'Room deleted']);
}

    /**
     * Display the specified resource.
     */
    }
