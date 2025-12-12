@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid">
    <!-- Welcome Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h2 class="card-title mb-0">
                        <i class="fas fa-wave-hand"></i> Welcome, {{ Auth::user()->name }}!
                    </h2>
                    <p class="text-muted mb-0 mt-2">
                        <i class="fas fa-user-tag"></i>
                        Role: <span class="badge bg-primary">{{ Auth::user()->roles->first()->name ?? 'User' }}</span>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        @can('view-users')
        <div class="col-md-6 col-lg-3 mb-3">
            <div class="card stat-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-2 text-white-50">Total Users</p>
                            <div class="stat-value">{{ $stats['users'] ?? 0 }}</div>
                        </div>
                        <i class="fas fa-users fa-3x text-white" style="opacity: 0.3;"></i>
                    </div>
                    <small class="text-white-50">System Users</small>
                </div>
            </div>
        </div>
        @endcan

        @can('view-customers')
        <div class="col-md-6 col-lg-3 mb-3">
            <div class="card stat-card stat-customers">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-2 text-white-50">Total Customers</p>
                            <div class="stat-value">{{ $stats['customers'] ?? 0 }}</div>
                        </div>
                        <i class="fas fa-building fa-3x text-white" style="opacity: 0.3;"></i>
                    </div>
                    <small class="text-white-50">Registered Customers</small>
                </div>
            </div>
        </div>
        @endcan

        @can('view-projects')
        <div class="col-md-6 col-lg-3 mb-3">
            <div class="card stat-card stat-projects">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-2 text-white-50">Total Projects</p>
                            <div class="stat-value">{{ $stats['projects'] ?? 0 }}</div>
                        </div>
                        <i class="fas fa-project-diagram fa-3x text-white" style="opacity: 0.3;"></i>
                    </div>
                    <small class="text-white-50">Active Projects</small>
                </div>
            </div>
        </div>
        @endcan

        @can('view-orders')
        <div class="col-md-6 col-lg-3 mb-3">
            <div class="card stat-card stat-orders">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-2 text-white-50">Total Orders</p>
                            <div class="stat-value">{{ $stats['orders'] ?? 0 }}</div>
                        </div>
                        <i class="fas fa-shopping-cart fa-3x text-white" style="opacity: 0.3;"></i>
                    </div>
                    <small class="text-white-50">Orders</small>
                </div>
            </div>
        </div>
        @endcan

        @can('view-tasks')
        <div class="col-md-6 col-lg-3 mb-3">
            <div class="card stat-card stat-tasks">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-2 text-white-50">Total Tasks</p>
                            <div class="stat-value">{{ $stats['tasks'] ?? 0 }}</div>
                        </div>
                        <i class="fas fa-tasks fa-3x text-white" style="opacity: 0.3;"></i>
                    </div>
                    <small class="text-white-50">Tasks</small>
                </div>
            </div>
        </div>
        @endcan

        @can('view-finances')
        <div class="col-md-6 col-lg-3 mb-3">
            <div class="card stat-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="mb-2 text-white-50">Total Income</p>
                            <div class="stat-value">${{ number_format($stats['income'] ?? 0, 0) }}</div>
                        </div>
                        <i class="fas fa-money-bill-wave fa-3x text-white" style="opacity: 0.3;"></i>
                    </div>
                    <small class="text-white-50">This Year</small>
                </div>
            </div>
        </div>
        @endcan
    </div>

    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-12">
            <h4 class="mb-3"><i class="fas fa-bolt"></i> Quick Actions</h4>
        </div>

        @can('create-users')
        <div class="col-md-6 col-lg-4 mb-3">
            <a href="{{ route('users.create') }}" class="card text-decoration-none text-dark h-100">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-user-plus text-primary"></i> Add User</h5>
                    <p class="card-text text-muted">Create a new user account</p>
                </div>
            </a>
        </div>
        @endcan

        @can('create-customers')
        <div class="col-md-6 col-lg-4 mb-3">
            <a href="{{ route('customers.create') }}" class="card text-decoration-none text-dark h-100">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-user-tie text-success"></i> Add Customer</h5>
                    <p class="card-text text-muted">Register a new customer</p>
                </div>
            </a>
        </div>
        @endcan

        @can('create-projects')
        <div class="col-md-6 col-lg-4 mb-3">
            <a href="{{ route('projects.create') }}" class="card text-decoration-none text-dark h-100">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-plus-circle text-info"></i> New Project</h5>
                    <p class="card-text text-muted">Start a new project</p>
                </div>
            </a>
        </div>
        @endcan

        @can('create-tasks')
        <div class="col-md-6 col-lg-4 mb-3">
            <a href="{{ route('tasks.create') }}" class="card text-decoration-none text-dark h-100">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-check-square text-warning"></i> Create Task</h5>
                    <p class="card-text text-muted">Add a new task</p>
                </div>
            </a>
        </div>
        @endcan

        @can('create-orders')
        <div class="col-md-6 col-lg-4 mb-3">
            <a href="{{ route('orders.create') }}" class="card text-decoration-none text-dark h-100">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-receipt text-danger"></i> New Order</h5>
                    <p class="card-text text-muted">Create a new order</p>
                </div>
            </a>
        </div>
        @endcan

        @can('create-finances')
        <div class="col-md-6 col-lg-4 mb-3">
            <a href="{{ route('finances.create') }}" class="card text-decoration-none text-dark h-100">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-handshake text-secondary"></i> Record Finance</h5>
                    <p class="card-text text-muted">Add a finance record</p>
                </div>
            </a>
        </div>
        @endcan
    </div>

    <!-- Recent Activity / Charts Section -->
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="fas fa-chart-bar"></i> Monthly Income</h5>
                </div>
                <div class="card-body">
                    <canvas id="incomeChart" height="250"></canvas>
                </div>
            </div>
        </div>

        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="fas fa-chart-pie"></i> Status Distribution</h5>
                </div>
                <div class="card-body">
                    <canvas id="statusChart" height="250"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

@section('extra-js')
<script>
    // Monthly Income Chart
    const incomeCtx = document.getElementById('incomeChart').getContext('2d');
    new Chart(incomeCtx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            datasets: [{
                label: 'Monthly Income',
                data: [12000, 19000, 3000, 5000, 2000, 3000, 5000, 10000, 8000, 12000, 15000, 20000],
                borderColor: '#667eea',
                backgroundColor: 'rgba(102, 126, 234, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#667eea',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return '$' + value.toLocaleString();
                        }
                    }
                }
            }
        }
    });

    // Status Distribution Chart
    const statusCtx = document.getElementById('statusChart').getContext('2d');
    new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: ['Completed', 'In Progress', 'Pending', 'On Hold'],
            datasets: [{
                data: [300, 150, 100, 50],
                backgroundColor: [
                    '#28a745',
                    '#667eea',
                    '#ffc107',
                    '#dc3545'
                ],
                borderColor: '#fff',
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                }
            }
        }
    });
</script>
@endsection

@endsection
