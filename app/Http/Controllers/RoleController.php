<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('can:role list')->only('index');
        $this->middleware('can:role create')->only(['create','store']);
        $this->middleware('can:role edit')->only(['edit','update']);
        $this->middleware('can:role delete')->only('destroy');
        $this->middleware('can:role view')->only('show');
    }

    public function index()
    {
        $roles = Role::with('permissions')->get();
        return view('roles.index', compact('roles'));
    }

    public function create()
    {
        $permissions = Permission::all();
        return view('roles.create', compact('permissions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'=>'required|unique:roles,name',
            'permissions'=>'array'
        ]);

        $role = Role::create(['name'=>$request->name]);
        $permissionIds = $request->permissions ?? [];
        $permissions = Permission::whereIn('id', $permissionIds)->get();
        $role->syncPermissions($permissions);

        return redirect()->route('roles.index')->with('success','Role created.');
    }

    public function show(Role $role)
    {
        return view('roles.show', compact('role'));
    }

    public function edit(Role $role)
    {
        $permissions = Permission::all();
        $rolePerms = $role->permissions->pluck('name')->toArray();
        return view('roles.edit', compact('role','permissions','rolePerms'));
    }

    public function update(Request $request, Role $role)
    {
        $request->validate([
            'name'=>"required|unique:roles,name,{$role->id}",
            'permissions'=>'array'
        ]);

        $role->update(['name'=>$request->name]);
        $permissionIds = $request->permissions ?? [];
        $permissions = Permission::whereIn('id', $permissionIds)->get();
        $role->syncPermissions($permissions);
        
        return redirect()->route('roles.index')->with('success','Role updated.');
    }

    public function destroy(Role $role)
    {
        $role->delete();
        return redirect()->route('roles.index')->with('success','Role deleted.');
    }
}