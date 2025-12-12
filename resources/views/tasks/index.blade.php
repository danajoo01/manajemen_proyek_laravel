@extends('layouts.app')

@section('title', 'Tasks Management')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2><i class="fas fa-tasks"></i> Tasks Management</h2>
        </div>
        <div class="col-md-4 text-end">
            @can('create-task')
            <a href="{{ route('tasks.create') }}" class="btn btn-primary">
                <i class="fas fa-check-square"></i> New Task
            </a>
            @endcan
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped" id="tasksTable">
                    <thead class="table-light">
                        <tr>
                            <th>Title</th>
                            <th>Project</th>
                            <th>Assigned To</th>
                            <th>Priority</th>
                            <th>Status</th>
                            <th>Due Date</th>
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
        var table = $('#tasksTable').DataTable({
            processing: true,
            serverSide: true,
            responsive: true,
            autoWidth: false,
            ajax: {
                url: "{{ route('tasks.index') }}",
                type: "GET"
            },
            columns: [
                { data: 'title', name: 'title' },
                { data: 'project_name', name: 'project_name', orderable: false, searchable: false },
                { data: 'assignee_name', name: 'assignee_name', orderable: false, searchable: false },
                { data: 'priority', name: 'priority', orderable: false, searchable: false },
                { data: 'status', name: 'status', orderable: false, searchable: false },
                { data: 'due_date', name: 'due_date' },
                { data: 'created_at', name: 'created_at' },
                { data: 'action', name: 'action', orderable: false, searchable: false, width: '120px' }
            ],
            pageLength: 25
        });
    });
</script>
@endsection

@endsection
