<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Project;
use App\Models\Order;
use App\Models\Task;
use App\Models\Finance;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $data = [];

        // Get counts based on user role
        if ($user->hasRole('Super Admin')) {
            $data['users'] = User::count();
            $data['projects'] = Project::count();
            $data['orders'] = Order::count();
            $data['tasks'] = Task::count();
        } elseif ($user->hasRole('Manager')) {
            $data['projects'] = Project::count();
            $data['orders'] = Order::count();
            $data['tasks'] = Task::count();
        } elseif ($user->hasRole('Staff')) {
            $data['projects'] = Project::count();
            $data['tasks'] = Task::where('assigned_to', $user->id)->count();
        } elseif ($user->hasRole('Finance')) {
            $data['orders'] = Order::count();
            $data['income'] = Finance::where('type', 'income')->sum('amount');
            $data['expenses'] = Finance::where('type', 'expense')->sum('amount');
        }

        return view('dashboard', $data);
    }
}
