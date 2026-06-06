<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        return response()->json(\App\Models\Payment::with(['house', 'resident'])->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'house_id' => 'required|exists:houses,id',
            'resident_id' => 'required|exists:residents,id',
            'amount' => 'required|numeric|min:0',
            'payment_date' => 'required|date',
            'type' => 'required|in:kebersihan,satpam',
            'for_month' => 'required|string',
            'status' => 'required|in:lunas,belum',
        ]);

        $payment = \App\Models\Payment::create($validated);
        return response()->json($payment, 201);
    }

    public function show(\App\Models\Payment $payment)
    {
        $payment->load(['house', 'resident']);
        return response()->json($payment);
    }

    public function update(Request $request, \App\Models\Payment $payment)
    {
        $validated = $request->validate([
            'house_id' => 'sometimes|required|exists:houses,id',
            'resident_id' => 'sometimes|required|exists:residents,id',
            'amount' => 'sometimes|required|numeric|min:0',
            'payment_date' => 'sometimes|required|date',
            'type' => 'sometimes|required|in:kebersihan,satpam',
            'for_month' => 'sometimes|required|string',
            'status' => 'sometimes|required|in:lunas,belum',
        ]);

        $payment->update($validated);
        return response()->json($payment);
    }

    public function destroy(\App\Models\Payment $payment)
    {
        $payment->delete();
        return response()->json(['message' => 'Payment deleted']);
    }
}
