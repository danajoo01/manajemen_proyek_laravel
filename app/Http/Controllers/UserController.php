<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    public function index()
    {
        if (request()->ajax()) {
            $data = User::with('roles')->get();
            return DataTables::of($data)
                ->addColumn('role', function ($row) {
                    return $row->roles->pluck('name')->map(function($name) {
                        return '<span class="badge bg-info">' . $name . '</span>';
                    })->implode(' ');
                })
                ->addColumn('status', function ($row) {
                    return '<span class="badge bg-success">Active</span>';
                })
                ->addColumn('action', function ($row) {
                    $buttons = '<div class="btn-group btn-group-sm" role="group">';

                    if (auth()->user()->can('edit-user')) {
                        $buttons .= '<a href="' . route('users.edit', $row->id) . '" class="btn btn-outline-primary" title="Edit"><i class="fas fa-edit"></i></a>';
                    }

                    if (auth()->user()->can('delete-user')) {
                        $buttons .= '<button type="button" class="btn btn-outline-danger" title="Delete" onclick="deleteUser(' . $row->id . ')"><i class="fas fa-trash"></i></button>';
                    }

                    $buttons .= '</div>';
                    return $buttons;
                })
                ->editColumn('created_at', function ($row) {
                    return $row->created_at->format('M d, Y');
                })
                ->rawColumns(['role', 'status', 'action'])
                ->make(true);
        }
        return view('users.index');
    }

    public function create()
    {
        $roles = Role::all();
        return view('users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'roles' => 'required|array',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        $user->syncRoles($validated['roles']);
        return redirect()->route('users.index')->with('success', 'User berhasil ditambahkan');
    }

    public function edit(User $user)
    {
        $roles = Role::all();
        return view('users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:6',
            'roles' => 'required|array',
        ]);

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => isset($validated['password']) ? Hash::make($validated['password']) : $user->password,
        ]);

        $user->syncRoles($validated['roles']);
        return redirect()->route('users.index')->with('success', 'User berhasil diupdate');
    }

    public function destroy(User $user)
    {
        $user->delete();

        if (request()->ajax()) {
            return response()->json(['success' => true, 'message' => 'User deleted successfully']);
        }

        return redirect()->route('users.index')->with('success', 'User berhasil dihapus');
    }
}
