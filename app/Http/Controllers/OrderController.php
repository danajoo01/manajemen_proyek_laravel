<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Finance;
use App\Models\Customer;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (request()->ajax()) {
            $orders = Order::with('customer', 'creator');
            return DataTables::of($orders)
                ->addColumn('customer_name', function ($order) {
                    return $order->customer ? $order->customer->name : '<span class="text-muted">-</span>';
                })
                ->addColumn('status', function ($order) {
                    if ($order->status === 'completed') {
                        return '<span class="badge bg-success">Completed</span>';
                    } elseif ($order->status === 'processing') {
                        return '<span class="badge bg-warning">Processing</span>';
                    } elseif ($order->status === 'cancelled') {
                        return '<span class="badge bg-danger">Cancelled</span>';
                    }
                    return '<span class="badge bg-secondary">Pending</span>';
                })
                ->addColumn('action', function ($order) {
                    $buttons = '<div class="btn-group btn-group-sm" role="group">';
                    if (auth()->user()->can('edit-order')) {
                        $buttons .= '<a href="' . route('orders.edit', $order->id) . '" class="btn btn-outline-primary" title="Edit"><i class="fas fa-edit"></i></a>';
                    }
                    if (auth()->user()->can('delete-order')) {
                        $buttons .= '<button type="button" class="btn btn-outline-danger" title="Delete" onclick="deleteResource(' . $order->id . ', \'orders\')"><i class="fas fa-trash"></i></button>';
                    }
                    $buttons .= '</div>';
                    return $buttons;
                })
                ->editColumn('amount', function ($order) {
                    return '<strong>$' . number_format($order->amount, 2) . '</strong>';
                })
                ->editColumn('created_at', function ($order) {
                    return $order->created_at->format('M d, Y');
                })
                ->rawColumns(['customer_name', 'status', 'amount', 'action'])
                ->make(true);
        }
        return view('orders.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (!auth()->user()->can('create-order')) {
            abort(403, 'Unauthorized action.');
        }
        $customers = Customer::all();
        return view('orders.create', compact('customers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if (!auth()->user()->can('create-order')) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'order_number' => 'required|string|unique:orders,order_number',
            'customer_id' => 'required|exists:customers,id',
            'status' => 'required|in:pending,processing,completed,cancelled',
            'amount' => 'required|numeric|min:0',
            'order_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        try {
            $validated['created_by'] = auth()->id();
            Order::create($validated);
            return redirect()->route('orders.index')
                ->with('success', 'Order created successfully.');
        } catch (\Exception $e) {
            return back()->withInput()
                ->with('error', 'Failed to create order. ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order)
    {
        $order->load('customer', 'creator', 'finances');
        return view('orders.show', compact('order'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Order $order)
    {
        if (!auth()->user()->can('edit-order')) {
            abort(403, 'Unauthorized action.');
        }
        $customers = Customer::all();
        return view('orders.edit', compact('order', 'customers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Order $order)
    {
        if (!auth()->user()->can('edit-order')) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'order_number' => 'required|string|unique:orders,order_number,' . $order->id,
            'customer_id' => 'required|exists:customers,id',
            'status' => 'required|in:pending,processing,completed,cancelled',
            'amount' => 'required|numeric|min:0',
            'order_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        try {
            DB::transaction(function () use ($order, $validated) {
                $oldStatus = $order->status;
                $newStatus = $validated['status'];

                $order->update($validated);

                // When status changes to completed, create finance record
                if ($oldStatus !== 'completed' && $newStatus === 'completed') {
                    Finance::create([
                        'type' => 'income',
                        'description' => 'Income from Order #' . $order->order_number,
                        'amount' => $order->amount,
                        'order_id' => $order->id,
                        'created_by' => auth()->id(),
                        'transaction_date' => now(),
                        'notes' => 'Auto-generated from order completion',
                    ]);
                }

                // Handle cancellation - remove related finances if cancelled
                if ($newStatus === 'cancelled' && $oldStatus !== 'cancelled') {
                    Finance::where('order_id', $order->id)->delete();
                }
            });

            return redirect()->route('orders.index')
                ->with('success', 'Order updated successfully.');
        } catch (\Exception $e) {
            return back()->withInput()
                ->with('error', 'Failed to update order. ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order)
    {
        if (!auth()->user()->can('delete-order')) {
            abort(403, 'Unauthorized action.');
        }

        try {
            DB::transaction(function () use ($order) {
                // Delete related finances first
                Finance::where('order_id', $order->id)->delete();
                $order->delete();
            });

            return response()->json(['success' => true, 'message' => 'Order deleted successfully.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to delete order.'], 400);
        }
    }
}
