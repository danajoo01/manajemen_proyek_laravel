<?php

namespace App\Http\Controllers;

use App\Models\Finance;
use App\Models\Order;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;

class FinanceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (request()->ajax()) {
            $finances = Finance::with('order', 'creator');

            // Apply filters
            if (request('type')) {
                $finances->where('type', request('type'));
            }
            if (request('start_date')) {
                $finances->whereDate('transaction_date', '>=', request('start_date'));
            }
            if (request('end_date')) {
                $finances->whereDate('transaction_date', '<=', request('end_date'));
            }

            return DataTables::of($finances)
                ->addColumn('type', function ($finance) {
                    if ($finance->type === 'income') {
                        return '<span class="badge bg-success"><i class="fas fa-arrow-up"></i> Income</span>';
                    }
                    return '<span class="badge bg-danger"><i class="fas fa-arrow-down"></i> Expense</span>';
                })
                ->addColumn('amount', function ($finance) {
                    $color = $finance->type === 'income' ? 'text-success' : 'text-danger';
                    $sign = $finance->type === 'income' ? '+' : '-';
                    return '<strong class="' . $color . '">' . $sign . '$' . number_format($finance->amount, 2) . '</strong>';
                })
                ->addColumn('action', function ($finance) {
                    $buttons = '<div class="btn-group btn-group-sm" role="group">';
                    if (auth()->user()->can('edit-finance')) {
                        $buttons .= '<a href="' . route('finances.edit', $finance->id) . '" class="btn btn-outline-primary" title="Edit"><i class="fas fa-edit"></i></a>';
                    }
                    if (auth()->user()->can('delete-finance')) {
                        $buttons .= '<button type="button" class="btn btn-outline-danger" title="Delete" onclick="deleteResource(' . $finance->id . ', \'finances\')"><i class="fas fa-trash"></i></button>';
                    }
                    $buttons .= '</div>';
                    return $buttons;
                })
                ->editColumn('transaction_date', function ($finance) {
                    return $finance->transaction_date->format('M d, Y');
                })
                ->editColumn('created_at', function ($finance) {
                    return $finance->created_at->format('M d, Y');
                })
                ->rawColumns(['type', 'amount', 'action'])
                ->make(true);
        }
        return view('finances.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (!auth()->user()->can('create-finance')) {
            abort(403, 'Unauthorized action.');
        }
        $orders = Order::all();
        return view('finances.create', compact('orders'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if (!auth()->user()->can('create-finance')) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'type' => 'required|in:income,expense',
            'description' => 'required|string|max:500',
            'amount' => 'required|numeric|min:0',
            'order_id' => 'nullable|exists:orders,id',
            'transaction_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        try {
            $validated['created_by'] = auth()->id();
            Finance::create($validated);
            return redirect()->route('finances.index')
                ->with('success', 'Finance record created successfully.');
        } catch (\Exception $e) {
            return back()->withInput()
                ->with('error', 'Failed to create finance record. ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Finance $finance)
    {
        $finance->load('order', 'creator');
        return view('finances.show', compact('finance'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Finance $finance)
    {
        if (!auth()->user()->can('edit-finance')) {
            abort(403, 'Unauthorized action.');
        }
        $orders = Order::all();
        return view('finances.edit', compact('finance', 'orders'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Finance $finance)
    {
        // Check if user has read-only role
        if (auth()->user()->hasRole(['manager', 'finance'])) {
            return back()->with('error', 'You do not have permission to edit finance records.');
        }

        $this->authorize('update', $finance);

        $validated = $request->validate([
            'type' => 'required|in:income,expense',
            'description' => 'required|string|max:500',
            'amount' => 'required|numeric|min:0',
            'order_id' => 'nullable|exists:orders,id',
            'transaction_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        try {
            $finance->update($validated);
            return redirect()->route('finances.index')
                ->with('success', 'Finance record updated successfully.');
        } catch (\Exception $e) {
            return back()->withInput()
                ->with('error', 'Failed to update finance record. ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Finance $finance)
    {
        // Check if user has read-only role
        if (auth()->user()->hasRole(['manager', 'finance'])) {
            return response()->json(['success' => false, 'message' => 'You do not have permission to delete finance records.'], 403);
        }

        $this->authorize('delete', $finance);

        try {
            $finance->delete();
            return response()->json(['success' => true, 'message' => 'Finance record deleted successfully.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to delete finance record.'], 400);
        }
    }

    /**
     * Get aggregated finance data by date range
     */
    public function getAggregates(Request $request)
    {
        $startDate = $request->input('start_date', now()->startOfMonth());
        $endDate = $request->input('end_date', now()->endOfMonth());

        $aggregates = Finance::whereBetween('transaction_date', [$startDate, $endDate])
            ->select('type', DB::raw('SUM(amount) as total'))
            ->groupBy('type')
            ->get()
            ->keyBy('type');

        $income = $aggregates->get('income')->total ?? 0;
        $expense = $aggregates->get('expense')->total ?? 0;
        $balance = $income - $expense;

        return response()->json([
            'income' => $income,
            'expense' => $expense,
            'balance' => $balance,
        ]);
    }
}
