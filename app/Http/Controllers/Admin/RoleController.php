<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Role;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::where('is_deleted', false)->orderBy('name')->paginate(20);
        return view('admin.roles.index', compact('roles'));
    }

    public function create()
    {
        return view('admin.roles.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100|unique:roles,name',
            'description' => 'nullable|string|max:255',
        ]);
        Role::create($data);
        return redirect()->route('roles.index')->with('success','Role created');
    }

    public function edit($id)
    {
        $role = Role::findOrFail($id);
        return view('admin.roles.edit', compact('role'));
    }

    public function update(Request $request, $id)
    {
        $role = Role::findOrFail($id);
        $data = $request->validate([
            'name' => 'required|string|max:100|unique:roles,name,' . $role->id,
            'description' => 'nullable|string|max:255',
        ]);
        $role->update($data);
        return redirect()->route('roles.index')->with('success','Role updated');
    }

    public function destroy($id)
    {
        $role = Role::findOrFail($id);
        $role->update(['is_deleted'=>true]);
        return redirect()->route('roles.index')->with('success','Role removed');
    }
}
