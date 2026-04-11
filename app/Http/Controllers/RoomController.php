<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Room;

class RoomController extends Controller
{
    public function index()
    {
        $rooms = Room::all();
        return view('roomsView', compact('rooms'));
    }

    public function store(Request $request)
    {
        Room::create([
            'room_number' => $request->room_number,
            'type' => $request->type,
            'status' => $request->status,
        ]);

        return redirect('/rooms');
    }

    public function edit($id)
    {
        $room = Room::findOrFail($id);
        return view('roomEdit', compact('room'));
    }

    public function update(Request $request, $id)
    {
        $room = Room::findOrFail($id);

        $room->update([
            'room_number' => $request->room_number,
            'type' => $request->type,
            'status' => $request->status,
        ]);

        return redirect('/rooms');
    }

    public function destroy($id)
    {
        Room::findOrFail($id)->delete();
        return redirect('/rooms');
    }
}