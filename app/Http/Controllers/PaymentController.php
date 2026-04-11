<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::all();
        return view('paymentView', compact('payments'));
    }

    public function store(Request $request)
    {
        Payment::create([
            'customer_name' => $request->customer_name,
            'room_number' => $request->room_number,
            'amount' => $request->amount,
            'payment_method' => $request->payment_method,
        ]);

        return redirect('/payments');
    }

    public function edit($id)
    {
        $payment = Payment::findOrFail($id);
        return view('paymentEdit', compact('payment'));
    }

    public function update(Request $request, $id)
    {
        $payment = Payment::findOrFail($id);

        $payment->update([
            'customer_name' => $request->customer_name,
            'room_number' => $request->room_number,
            'amount' => $request->amount,
            'payment_method' => $request->payment_method,
        ]);

        return redirect('/payments');
    }

    public function destroy($id)
    {
        Payment::findOrFail($id)->delete();
        return redirect('/payments');
    }
}