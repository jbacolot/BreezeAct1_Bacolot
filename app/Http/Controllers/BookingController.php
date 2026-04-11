<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Customer;
use App\Models\Room;



class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::all();
        return view('bookingListView', compact('bookings'));
    }

    public function store(Request $request)
{
   
    Booking::create([
        'customer_name' => $request->customer_name,
        'room_number' => $request->room_number,
        'room_type' => $request->room_type,
        'checkin_date' => $request->checkin_date,
        'checkout_date' => $request->checkout_date,
    ]);

  
    Customer::create([
        'name' => $request->customer_name,
        'address' => $request->address,
        'contact_number' => $request->contact_number,
        'email' => $request->email,
    ]);

    Room::create([
    'room_number' => $request->room_number,
    'type' => $request->room_type,
    'status' => 'Occupied'
]);
    return redirect('/booking-list');
}
    

    public function create()
{
    return view('bookingView');
}
    public function edit($id)
    {
        $booking = Booking::findOrFail($id);
        return view('bookingView', compact('booking'));
    }

    public function update(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);

        $booking->update([
            'customer_name' => $request->customer_name,
            'room_number' => $request->room_number,
            'room_type' => $request->room_type,
            'checkin_date' => $request->checkin_date,
            'checkout_date' => $request->checkout_date,
        ]);

        return redirect('/bookings');
    }

    public function destroy($id)
    {
        $booking = Booking::findOrFail($id);
        $booking->delete();

        return redirect('/bookings');
    }
}