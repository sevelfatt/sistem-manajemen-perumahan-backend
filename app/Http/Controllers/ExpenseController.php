<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index()
    {
        return response()->json(\App\Models\Expense::all());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'expense_date' => 'required|date',
            'type' => 'required|in:rutin,insidental',
        ]);

        $expense = \App\Models\Expense::create($validated);
        return response()->json($expense, 201);
    }

    public function show(\App\Models\Expense $expense)
    {
        return response()->json($expense);
    }

    public function update(Request $request, \App\Models\Expense $expense)
    {
        $validated = $request->validate([
            'description' => 'sometimes|required|string|max:255',
            'amount' => 'sometimes|required|numeric|min:0',
            'expense_date' => 'sometimes|required|date',
            'type' => 'sometimes|required|in:rutin,insidental',
        ]);

        $expense->update($validated);
        return response()->json($expense);
    }

    public function destroy(\App\Models\Expense $expense)
    {
        $expense->delete();
        return response()->json(['message' => 'Expense deleted']);
    }
}
