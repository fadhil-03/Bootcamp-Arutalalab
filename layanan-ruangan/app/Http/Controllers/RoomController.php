<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/rooms",
     *     summary="Get all rooms",
     *     description="Retrieve a list of all rooms",
     *     tags={"Rooms"},
     *     @OA\Response(
     *         response=200,
     *         description="List of rooms retrieved successfully",
     *         @OA\JsonContent(
     *             type="array",
     *             @OA\Items(
     *                 type="object",
     *                 @OA\Property(property="id", type="integer", example=1),
     *                 @OA\Property(property="name", type="string", example="Meeting Room A"),
     *                 @OA\Property(property="capacity", type="integer", example=10),
     *                 @OA\Property(property="facilities", type="array", @OA\Items(type="string"), example={"Projector", "Whiteboard", "AC"}),
     *                 @OA\Property(property="created_at", type="string", example="2024-01-15T10:30:00.000000Z"),
     *                 @OA\Property(property="updated_at", type="string", example="2024-01-15T10:30:00.000000Z")
     *             )
     *         )
     *     )
     * )
     * 
     * Display a listing of the resource.
     */
    public function index()
    {
        $rooms = Room::all();
        
        // TAMBAHAN BARU: Format data untuk UI dinamis
        $formattedRooms = $rooms->map(function ($room) {
            // Convert facilities string ke array untuk konsistensi
            $facilities = $room->facilities;
            if (is_string($facilities) && !empty($facilities)) {
                // Split facilities yang dipisah koma menjadi array
                $facilities = array_map('trim', explode(',', $facilities));
                // Filter empty values
                $facilities = array_filter($facilities, function($facility) {
                    return !empty($facility);
                });
                // Reset array keys
                $facilities = array_values($facilities);
            } elseif (empty($facilities)) {
                $facilities = [];
            }
            
            return [
                'id' => $room->id,
                'name' => $room->name,
                'capacity' => $room->capacity ?? 0,
                'facilities' => $facilities,
                'created_at' => $room->created_at,
                'updated_at' => $room->updated_at,
            ];
        });
        
        return response()->json($formattedRooms);
    }

    /**
     * @OA\Post(
     *     path="/api/rooms",
     *     summary="Create a new room",
     *     description="Create a new room in the system",
     *     tags={"Rooms"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"name", "capacity"},
     *             @OA\Property(property="name", type="string", example="Meeting Room B"),
     *             @OA\Property(property="capacity", type="integer", example=15),
     *             @OA\Property(property="facilities", type="string", example="TV, Air Conditioner")
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Room created successfully",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="id", type="integer", example=1),
     *             @OA\Property(property="name", type="string", example="Meeting Room B"),
     *             @OA\Property(property="capacity", type="integer", example=15),
     *             @OA\Property(property="facilities", type="array", @OA\Items(type="string"), example={"TV", "Air Conditioner"}),
     *             @OA\Property(property="created_at", type="string", example="2024-01-15T10:30:00.000000Z"),
     *             @OA\Property(property="updated_at", type="string", example="2024-01-15T10:30:00.000000Z")
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation error",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="The given data was invalid."),
     *             @OA\Property(property="errors", type="object")
     *         )
     *     )
     * )
     * 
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

        // TAMBAHAN BARU: Format response untuk konsistensi
        $facilities = $room->facilities;
        if (is_string($facilities) && !empty($facilities)) {
            $facilities = array_values(array_filter(array_map('trim', explode(',', $facilities))));
        } else {
            $facilities = [];
        }

        $response = [
            'id' => $room->id,
            'name' => $room->name,
            'capacity' => $room->capacity,
            'facilities' => $facilities,
            'created_at' => $room->created_at,
            'updated_at' => $room->updated_at,
        ];

        return response()->json($response, 201);
    }

    /**
     * @OA\Get(
     *     path="/api/rooms/{id}",
     *     summary="Get room by ID",
     *     description="Retrieve a specific room by its ID",
     *     tags={"Rooms"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="Room ID",
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Room retrieved successfully",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="id", type="integer", example=1),
     *             @OA\Property(property="name", type="string", example="Meeting Room A"),
     *             @OA\Property(property="capacity", type="integer", example=10),
     *             @OA\Property(property="facilities", type="array", @OA\Items(type="string"), example={"Projector", "Whiteboard"}),
     *             @OA\Property(property="created_at", type="string", example="2024-01-15T10:30:00.000000Z"),
     *             @OA\Property(property="updated_at", type="string", example="2024-01-15T10:30:00.000000Z")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Room not found",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="No query results for model [App\\Models\\Room]")
     *         )
     *     )
     * )
     */
    public function show(Room $room)
    {
        // TAMBAHAN BARU: Format facilities untuk konsistensi
        $facilities = $room->facilities;
        if (is_string($facilities) && !empty($facilities)) {
            $facilities = array_values(array_filter(array_map('trim', explode(',', $facilities))));
        } else {
            $facilities = [];
        }

        $response = [
            'id' => $room->id,
            'name' => $room->name,
            'capacity' => $room->capacity,
            'facilities' => $facilities,
            'created_at' => $room->created_at,
            'updated_at' => $room->updated_at,
        ];

        return response()->json($response);
    }

    /**
     * @OA\Put(
     *     path="/api/rooms/{id}",
     *     summary="Update room",
     *     description="Update an existing room",
     *     tags={"Rooms"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="Room ID",
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="name", type="string", example="Updated Meeting Room"),
     *             @OA\Property(property="capacity", type="integer", example=20),
     *             @OA\Property(property="facilities", type="string", example="Updated facilities")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Room updated successfully",
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="id", type="integer", example=1),
     *             @OA\Property(property="name", type="string", example="Updated Meeting Room"),
     *             @OA\Property(property="capacity", type="integer", example=20),
     *             @OA\Property(property="facilities", type="array", @OA\Items(type="string"), example={"Updated", "facilities"}),
     *             @OA\Property(property="created_at", type="string", example="2024-01-15T10:30:00.000000Z"),
     *             @OA\Property(property="updated_at", type="string", example="2024-01-15T10:30:00.000000Z")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Room not found"
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation error"
     *     )
     * )
     */
    public function update(Request $request, Room $room)
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string',
            'capacity' => 'sometimes|required|integer',
            'facilities' => 'nullable|string',
        ]);

        $room->update($validated);

        // TAMBAHAN BARU: Format response untuk konsistensi
        $facilities = $room->facilities;
        if (is_string($facilities) && !empty($facilities)) {
            $facilities = array_values(array_filter(array_map('trim', explode(',', $facilities))));
        } else {
            $facilities = [];
        }

        $response = [
            'id' => $room->id,
            'name' => $room->name,
            'capacity' => $room->capacity,
            'facilities' => $facilities,
            'created_at' => $room->created_at,
            'updated_at' => $room->updated_at,
        ];

        return response()->json($response);
    }

    /**
     * @OA\Delete(
     *     path="/api/rooms/{id}",
     *     summary="Delete room",
     *     description="Delete a room from the system",
     *     tags={"Rooms"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         description="Room ID",
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Room deleted successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Room deleted")
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Room not found",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="No query results for model [App\\Models\\Room]")
     *         )
     *     )
     * )
     */
    public function destroy(Room $room)
    {
        $room->delete();

        return response()->json(['message' => 'Room deleted']);
    }

    /**
     * Display the specified resource.
     */
}