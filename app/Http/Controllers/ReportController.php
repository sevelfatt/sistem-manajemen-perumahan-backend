<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function summary(Request $request)
    {
        $year = $request->query('year', now()->year);
        $driver = \Illuminate\Support\Facades\DB::connection()->getDriverName();
        $paymentDateFormat = $driver === 'sqlite' ? "strftime('%Y-%m', payment_date)" : 'DATE_FORMAT(payment_date, "%Y-%m")';
        $expenseDateFormat = $driver === 'sqlite' ? "strftime('%Y-%m', expense_date)" : 'DATE_FORMAT(expense_date, "%Y-%m")';

        $payments = \App\Models\Payment::selectRaw("$paymentDateFormat as month, SUM(amount) as total_income")
            ->whereYear('payment_date', $year)
            ->where('status', 'lunas')
            ->groupBy('month')
            ->get()
            ->keyBy('month');

        $expenses = \App\Models\Expense::selectRaw("$expenseDateFormat as month, SUM(amount) as total_expense")
            ->whereYear('expense_date', $year)
            ->groupBy('month')
            ->get()
            ->keyBy('month');

        $months = [];
        for ($i = 1; $i <= 12; $i++) {
            $monthStr = $year . '-' . str_pad($i, 2, '0', STR_PAD_LEFT);
            $income = $payments->get($monthStr)->total_income ?? 0;
            $expense = $expenses->get($monthStr)->total_expense ?? 0;
            $months[] = [
                'month' => $monthStr,
                'income' => (float) $income,
                'expense' => (float) $expense,
                'balance' => (float) ($income - $expense)
            ];
        }

        return response()->json($months);
    }

    public function detail(Request $request, $year_month)
    {
        // year_month format: YYYY-MM
        $payments = \App\Models\Payment::with(['house', 'resident'])
            ->where('payment_date', 'like', $year_month . '%')
            ->get();

        $expenses = \App\Models\Expense::where('expense_date', 'like', $year_month . '%')->get();

        return response()->json([
            'month' => $year_month,
            'incomes' => $payments,
            'expenses' => $expenses,
        ]);
    }
}
