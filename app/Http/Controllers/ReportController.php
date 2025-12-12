<?php

namespace App\Http\Controllers;

use App\Models\Finance;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));

        $income = Finance::where('type', 'income')
            ->whereBetween('transaction_date', [$startDate, $endDate])
            ->sum('amount');

        $expenses = Finance::where('type', 'expense')
            ->whereBetween('transaction_date', [$startDate, $endDate])
            ->sum('amount');

        $profit = $income - $expenses;

        $transactions = Finance::whereBetween('transaction_date', [$startDate, $endDate])
            ->with(['order', 'creator'])
            ->orderBy('transaction_date', 'desc')
            ->get();

        $summary = [
            'total_income' => $income,
            'total_expenses' => $expenses,
            'total_profit' => $profit
        ];

        return view('reports.index', compact('income', 'expenses', 'profit', 'startDate', 'endDate', 'transactions', 'summary'));
    }

    public function getData(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));

        $finances = Finance::whereBetween('transaction_date', [$startDate, $endDate])
            ->with(['creator', 'order'])
            ->orderBy('transaction_date', 'desc')
            ->get();

        return response()->json([
            'data' => $finances,
            'income' => $finances->where('type', 'income')->sum('amount'),
            'expenses' => $finances->where('type', 'expense')->sum('amount'),
        ]);
    }
}
