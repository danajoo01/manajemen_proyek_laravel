<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (request()->ajax()) {
            $tasks = Task::with('project', 'assignee');
            return DataTables::of($tasks)
                ->addColumn('project_name', function ($task) {
                    return $task->project ? '<span class="badge bg-secondary">' . $task->project->name . '</span>' : '<span class="text-muted">-</span>';
                })
                ->addColumn('assignee_name', function ($task) {
                    return $task->assignee ? '<span class="badge bg-info">' . $task->assignee->name . '</span>' : '<span class="text-muted">-</span>';
                })
                ->addColumn('priority', function ($task) {
                    if ($task->priority === 'high') {
                        return '<span class="badge bg-danger">High</span>';
                    } elseif ($task->priority === 'medium') {
                        return '<span class="badge bg-warning">Medium</span>';
                    }
                    return '<span class="badge bg-success">Low</span>';
                })
                ->addColumn('status', function ($task) {
                    if ($task->status === 'completed') {
                        return '<span class="badge bg-success">Completed</span>';
                    } elseif ($task->status === 'in_progress') {
                        return '<span class="badge bg-warning">In Progress</span>';
                    }
                    return '<span class="badge bg-secondary">Pending</span>';
                })
                ->addColumn('action', function ($task) {
                    $buttons = '<div class="btn-group btn-group-sm" role="group">';
                    if (auth()->user()->can('edit-task')) {
                        $buttons .= '<a href="' . route('tasks.edit', $task->id) . '" class="btn btn-outline-primary" title="Edit"><i class="fas fa-edit"></i></a>';
                    }
                    if (auth()->user()->can('delete-task')) {
                        $buttons .= '<button type="button" class="btn btn-outline-danger" title="Delete" onclick="deleteResource(' . $task->id . ', \'tasks\')"><i class="fas fa-trash"></i></button>';
                    }
                    $buttons .= '</div>';
                    return $buttons;
                })
                ->editColumn('due_date', function ($task) {
                    return $task->due_date ? $task->due_date->format('M d, Y') : '-';
                })
                ->editColumn('created_at', function ($task) {
                    return $task->created_at->format('M d, Y');
                })
                ->rawColumns(['project_name', 'assignee_name', 'priority', 'status', 'action'])
                ->make(true);
        }
        return view('tasks.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (!auth()->user()->can('create-task')) {
            abort(403, 'Unauthorized action.');
        }
        $projects = Project::all();
        $users = User::all();
        return view('tasks.create', compact('projects', 'users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if (!auth()->user()->can('create-task')) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'project_id' => 'required|exists:projects,id',
            'assigned_to' => 'nullable|exists:users,id',
            'status' => 'required|in:pending,in_progress,completed,cancelled',
            'priority' => 'required|in:low,medium,high,urgent',
            'due_date' => 'required|date',
        ]);

        try {
            Task::create($validated);
            return redirect()->route('tasks.index')
                ->with('success', 'Task created successfully.');
        } catch (\Exception $e) {
            return back()->withInput()
                ->with('error', 'Failed to create task. ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Task $task)
    {
        $task->load('project', 'assignee');
        return view('tasks.show', compact('task'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Task $task)
    {
        if (!auth()->user()->can('edit-task')) {
            abort(403, 'Unauthorized action.');
        }
        $projects = Project::all();
        $users = User::all();
        return view('tasks.edit', compact('task', 'projects', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Task $task)
    {
        if (!auth()->user()->can('edit-task')) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'project_id' => 'required|exists:projects,id',
            'assigned_to' => 'nullable|exists:users,id',
            'status' => 'required|in:pending,in_progress,completed,cancelled',
            'priority' => 'required|in:low,medium,high,urgent',
            'due_date' => 'required|date',
        ]);

        try {
            $task->update($validated);
            return redirect()->route('tasks.index')
                ->with('success', 'Task updated successfully.');
        } catch (\Exception $e) {
            return back()->withInput()
                ->with('error', 'Failed to update task. ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        if (!auth()->user()->can('delete-task')) {
            abort(403, 'Unauthorized action.');
        }

        try {
            $task->delete();
            return response()->json(['success' => true, 'message' => 'Task deleted successfully.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to delete task.'], 400);
        }
    }
}
