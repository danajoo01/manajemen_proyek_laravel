<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (request()->ajax()) {
            $projects = Project::with('creator');
            return DataTables::of($projects)
                ->addColumn('status', function ($project) {
                    if ($project->status === 'completed') {
                        return '<span class="badge bg-success">Completed</span>';
                    } elseif ($project->status === 'active') {
                        return '<span class="badge bg-warning">Active</span>';
                    } elseif ($project->status === 'cancelled') {
                        return '<span class="badge bg-danger">Cancelled</span>';
                    }
                    return '<span class="badge bg-secondary">Pending</span>';
                })
                ->addColumn('action', function ($project) {
                    $buttons = '<div class="btn-group btn-group-sm" role="group">';
                    if (auth()->user()->can('edit-project')) {
                        $buttons .= '<a href="' . route('projects.edit', $project->id) . '" class="btn btn-outline-primary" title="Edit"><i class="fas fa-edit"></i></a>';
                    }
                    if (auth()->user()->can('delete-project')) {
                        $buttons .= '<button type="button" class="btn btn-outline-danger" title="Delete" onclick="deleteResource(' . $project->id . ', \'projects\')"><i class="fas fa-trash"></i></button>';
                    }
                    $buttons .= '</div>';
                    return $buttons;
                })
                ->editColumn('start_date', function ($project) {
                    return $project->start_date ? $project->start_date->format('M d, Y') : '-';
                })
                ->editColumn('end_date', function ($project) {
                    return $project->end_date ? $project->end_date->format('M d, Y') : '-';
                })
                ->editColumn('created_at', function ($project) {
                    return $project->created_at->format('M d, Y');
                })
                ->rawColumns(['status', 'action'])
                ->make(true);
        }
        return view('projects.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (!auth()->user()->can('create-project')) {
            abort(403, 'Unauthorized action.');
        }
        $users = User::all();
        return view('projects.create', compact('users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if (!auth()->user()->can('create-project')) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:pending,active,completed,cancelled',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
        ]);

        try {
            $validated['created_by'] = auth()->id();
            Project::create($validated);
            return redirect()->route('projects.index')
                ->with('success', 'Project created successfully.');
        } catch (\Exception $e) {
            return back()->withInput()
                ->with('error', 'Failed to create project. ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Project $project)
    {
        $project->load('creator', 'tasks');
        return view('projects.show', compact('project'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Project $project)
    {
        if (!auth()->user()->can('edit-project')) {
            abort(403, 'Unauthorized action.');
        }
        $users = User::all();
        return view('projects.edit', compact('project', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Project $project)
    {
        if (!auth()->user()->can('edit-project')) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'required|in:pending,active,completed,cancelled',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
        ]);

        try {
            $project->update($validated);
            return redirect()->route('projects.index')
                ->with('success', 'Project updated successfully.');
        } catch (\Exception $e) {
            return back()->withInput()
                ->with('error', 'Failed to update project. ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project)
    {
        if (!auth()->user()->can('delete-project')) {
            abort(403, 'Unauthorized action.');
        }

        try {
            $project->delete();
            return response()->json(['success' => true, 'message' => 'Project deleted successfully.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Failed to delete project.'], 400);
        }
    }
}
