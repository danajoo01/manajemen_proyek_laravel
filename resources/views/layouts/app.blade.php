<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Project Management System')</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.js"></script>

    <style>
        :root {
            --primary-color: #0d6efd;
            --sidebar-bg: #f8f9fa;
            --sidebar-width: 140px;
        }

        body {
            background-color: #f5f5f5;
        }

        .navbar {
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .sidebar {
            background-color: var(--sidebar-bg);
            min-height: calc(100vh - 70px);
            border-right: 1px solid #dee2e6;
            padding: 8px 0;
            position: sticky;
            top: 70px;
            width: var(--sidebar-width);
            transition: width 0.3s ease;
            overflow: hidden;
        }

        .sidebar.collapsed {
            --sidebar-width: 60px;
        }

        .sidebar.collapsed .nav-link span {
            display: none;
        }

        .sidebar.collapsed .toggle-btn {
            transform: rotate(180deg);
        }

        .toggle-sidebar-btn {
            padding: 8px 12px;
            cursor: pointer;
            border: none;
            background: none;
            color: #333;
            width: 100%;
            text-align: left;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .toggle-sidebar-btn:hover {
            background-color: #e9ecef;
        }

        .toggle-btn {
            display: inline-block;
            transition: transform 0.3s ease;
        }

        .main-content {
            padding: 18px;
            transition: margin-left 0.3s ease;
        }

        .nav-link {
            color: #333;
            padding: 8px 12px;
            border-left: 4px solid transparent;
            transition: all 0.3s ease;
            font-size: 0.9rem;
            white-space: nowrap;
        }

        .nav-link:hover,
        .nav-link.active {
            background-color: #e9ecef;
            border-left-color: var(--primary-color);
            color: var(--primary-color);
        }

        .nav-link i {
            margin-right: 10px;
            width: 20px;
        }

        .card {
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            border: none;
        }

        .btn-sm {
            padding: 0.4rem 0.8rem;
            font-size: 0.875rem;
        }

        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
        }

        .stat-card.stat-customers {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }

        .stat-card.stat-projects {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }

        .stat-card.stat-orders {
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
        }

        .stat-card.stat-tasks {
            background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        }

        .stat-value {
            font-size: 2rem;
            font-weight: bold;
        }

        .user-dropdown {
            cursor: pointer;
            padding: 0.5rem 1rem !important;
        }

        .dropdown-menu {
            min-width: 150px;
        }

        .dropdown-item {
            padding: 0.5rem 1rem;
        }

        .alert {
            border: none;
            border-radius: 0.5rem;
        }

        @media (max-width: 991.98px) {
            .sidebar {
                display: none;
            }

            .main-content {
                margin-left: 0;
            }
        }
    </style>

    @yield('extra-css')
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('dashboard') }}">
                <i class="fas fa-project-diagram"></i> Project Manager
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    @auth
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle user-dropdown" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-user-circle"></i> {{ Auth::user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                            <li><a class="dropdown-item" href="#">Profile</a></li>
                            <li><a class="dropdown-item" href="#">Settings</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                                    @csrf
                                    <button type="submit" class="dropdown-item">
                                        <i class="fas fa-sign-out-alt"></i> Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                    @else
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">Login</a>
                    </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Container -->
    <div class="d-flex">
        <!-- Sidebar -->
        @auth
        <aside class="sidebar" id="sidebar" style="width: var(--sidebar-width);">
            <button class="toggle-sidebar-btn" onclick="toggleSidebar()" title="Toggle Sidebar">
                <i class="fas fa-chevron-left toggle-btn"></i> <span>Menu</span>
            </button>
            <nav class="nav flex-column">
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                   href="{{ route('dashboard') }}" title="Dashboard">
                    <i class="fas fa-chart-line"></i> <span>Dashboard</span>
                </a>

                @can('view-users')
                <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}"
                   href="{{ route('users.index') }}" title="Users">
                    <i class="fas fa-users"></i> <span>Users</span>
                </a>
                @endcan

                @can('view-customers')
                <a class="nav-link {{ request()->routeIs('customers.*') ? 'active' : '' }}"
                   href="{{ route('customers.index') }}" title="Customers">
                    <i class="fas fa-building"></i> <span>Customers</span>
                </a>
                @endcan

                @can('view-projects')
                <a class="nav-link {{ request()->routeIs('projects.*') ? 'active' : '' }}"
                   href="{{ route('projects.index') }}" title="Projects">
                    <i class="fas fa-project-diagram"></i> <span>Projects</span>
                </a>
                @endcan

                @can('view-tasks')
                <a class="nav-link {{ request()->routeIs('tasks.*') ? 'active' : '' }}"
                   href="{{ route('tasks.index') }}" title="Tasks">
                    <i class="fas fa-tasks"></i> <span>Tasks</span>
                </a>
                @endcan

                @can('view-orders')
                <a class="nav-link {{ request()->routeIs('orders.*') ? 'active' : '' }}"
                   href="{{ route('orders.index') }}" title="Orders">
                    <i class="fas fa-shopping-cart"></i> <span>Orders</span>
                </a>
                @endcan

                @can('view-finances')
                <a class="nav-link {{ request()->routeIs('finances.*') ? 'active' : '' }}"
                   href="{{ route('finances.index') }}" title="Finances">
                    <i class="fas fa-money-bill-wave"></i> <span>Finances</span>
                </a>
                @endcan

                @can('view-reports')
                <a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}"
                   href="{{ route('reports.index') }}" title="Reports">
                    <i class="fas fa-chart-bar"></i> <span>Reports</span>
                </a>
                @endcan
            </nav>
        </aside>
        @endauth

        <!-- Main Content -->
        <main class="main-content" style="flex: 1;">
            <!-- Alert Messages -->
            @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle"></i> <strong>Validation Error!</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-times-circle"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            @if (session('warning'))
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle"></i> {{ session('warning') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            @if (session('info'))
            <div class="alert alert-info alert-dismissible fade show" role="alert">
                <i class="fas fa-info-circle"></i> {{ session('info') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            <!-- Page Content -->
            @yield('content')
        </main>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-4 mt-5">
        <div class="container-fluid">
            <p class="mb-0">&copy; {{ date('Y') }} Project Management System. All rights reserved.</p>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>

    <script>
        // Initialize DataTables with custom configuration
        function initializeDataTable(selector = '#dataTable', options = {}) {
            const defaults = {
                responsive: true,
                processing: true,
                serverSide: true,
                ajax: $(selector).data('url'),
                columns: $(selector).data('columns'),
                order: [[0, 'asc']],
                pageLength: 25
            };

            return $(selector).DataTable(Object.assign(defaults, options));
        }

        // Confirm delete action
        function confirmDelete(event, message = 'Are you sure you want to delete this record?') {
            if (!confirm(message)) {
                event.preventDefault();
            }
        }

        // Delete resource via AJAX
        function deleteResource(id, resource) {
            if (confirm('Are you sure you want to delete this record?')) {
                $.ajax({
                    url: '/' + resource + '/' + id,
                    type: 'POST',
                    data: {
                        _method: 'DELETE',
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        // Reload DataTable
                        var table = $('table').DataTable();
                        if (table.length > 0) {
                            table.ajax.reload();
                        } else {
                            location.reload();
                        }
                        showToast('Record deleted successfully!', 'success');
                    },
                    error: function(xhr) {
                        showToast('Error deleting record: ' + (xhr.responseJSON?.message || 'Unknown error'), 'danger');
                    }
                });
            }
        }

        // Show toast notification
        function showToast(message, type = 'success') {
            const alertClass = `alert-${type}`;
            const icon = type === 'success' ? 'check-circle' : 'exclamation-circle';
            const html = `
                <div class="alert ${alertClass} alert-dismissible fade show" role="alert">
                    <i class="fas fa-${icon}"></i> ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            `;
            $('.main-content').prepend(html);
        }

        // Toggle sidebar collapse
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('collapsed');

            // Save state to localStorage
            localStorage.setItem('sidebarCollapsed', sidebar.classList.contains('collapsed'));
        }

        // Load sidebar state on page load
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebar');
            if (sidebar && localStorage.getItem('sidebarCollapsed') === 'true') {
                sidebar.classList.add('collapsed');
            }
        });
    </script>

    @yield('extra-js')
</body>
</html>
