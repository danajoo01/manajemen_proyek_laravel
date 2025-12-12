@extends('layouts.app')

@section('title', 'Projects Management')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2><i class="fas fa-project-diagram"></i> Projects Management</h2>
        </div>
        <div class="col-md-4 text-end">
            @can('create-project')
            <a href="{{ route('projects.create') }}" class="btn btn-primary">
                <i class="fas fa-plus-circle"></i> New Project
            </a>
            @endcan
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped" id="projectsTable">
                    <thead class="table-light">
                        <tr>
                            <th>Project Name</th>
                            <th>Status</th>
                            <th>Start Date</th>
                            <th>End Date</th>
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
        var table = $('#projectsTable').DataTable({
            processing: true,
            serverSide: true,
            responsive: true,
            autoWidth: false,
            ajax: {
                url: "{{ route('projects.index') }}",
                type: "GET"
            },
            columns: [
                { data: 'name', name: 'name' },
                { data: 'status', name: 'status', orderable: false, searchable: false },
                { data: 'start_date', name: 'start_date' },
                { data: 'end_date', name: 'end_date' },
                { data: 'created_at', name: 'created_at' },
                { data: 'action', name: 'action', orderable: false, searchable: false, width: '120px' }
            ],
            pageLength: 25
        });
    });
</script>
@endsection

@endsection
