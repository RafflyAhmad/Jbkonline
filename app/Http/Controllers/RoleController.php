<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function index()
    {
        return response()->json(Role::with('users')->get());
    }

    public function show($id)
    {
        return response()->json(Role::with('users')->findOrFail($id));
    }

    public function store(Request $request)
    {
        $role = Role::create($request->only('name'));
        return response()->json($role, 201);
    }

    public function update(Request $request, $id)
    {
        $role = Role::findOrFail($id);
        $role->update($request->only('name'));
        return response()->json($role);
    }

    public function destroy($id)
    {
        Role::destroy($id);
        return response()->json(['message' => 'Role deleted']);
    }
}