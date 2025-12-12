@extends('layouts.app')

@section('title', 'Orders Management')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2><i class="fas fa-shopping-cart"></i> Orders Management</h2>
        </div>
        <div class="col-md-4 text-end">
            @can('create-order')
            <a href="{{ route('orders.create') }}" class="btn btn-primary">
                <i class="fas fa-receipt"></i> New Order
            </a>
            @endcan
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped" id="ordersTable">
                    <thead class="table-light">
                        <tr>
                            <th>Order Number</th>
                            <th>Customer</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Created</th>
                            <th style="width: 120px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@section('extra-js')
<script>
    $(function() {
        var table = $('#ordersTable').DataTable({
            processing: true,
            serverSide: true,
            responsive: true,
            autoWidth: false,
            ajax: {
                url: "{{ route('orders.index') }}",
                type: "GET"
            },
            columns: [
                { data: 'order_number', name: 'order_number' },
                { data: 'customer_name', name: 'customer_name', orderable: false, searchable: false },
                { data: 'amount', name: 'amount' },
                { data: 'status', name: 'status', orderable: false, searchable: false },
                { data: 'created_at', name: 'created_at' },
                { data: 'action', name: 'action', orderable: false, searchable: false, width: '120px' }
            ],
            pageLength: 25
        });
    });
</script>
@endsection

@endsection
