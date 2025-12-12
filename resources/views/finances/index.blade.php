@extends('layouts.app')

@section('title', 'Finances Management')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2><i class="fas fa-money-bill-wave"></i> Finances Management</h2>
        </div>
        <div class="col-md-4 text-end">
            @can('create-finance')
            <a href="{{ route('finances.create') }}" class="btn btn-primary">
                <i class="fas fa-plus-circle"></i> New Record
            </a>
            @endcan
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped" id="financesTable">
                    <thead class="table-light">
                        <tr>
                            <th>Type</th>
                            <th>Description</th>
                            <th>Amount</th>
                            <th>Date</th>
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
        var table = $('#financesTable').DataTable({
            processing: true,
            serverSide: true,
            responsive: true,
            autoWidth: false,
            ajax: {
                url: "{{ route('finances.index') }}",
                type: "GET"
            },
            columns: [
                { data: 'type', name: 'type', orderable: false, searchable: false },
                { data: 'description', name: 'description' },
                { data: 'amount', name: 'amount' },
                { data: 'transaction_date', name: 'transaction_date' },
                { data: 'created_at', name: 'created_at' },
                { data: 'action', name: 'action', orderable: false, searchable: false, width: '120px' }
            ],
            pageLength: 25
        });
    });
</script>
@endsection

@endsection
