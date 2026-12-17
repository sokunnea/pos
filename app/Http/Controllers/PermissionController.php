<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use Illuminate\Http\Request;

class PermissionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       return view('permission.index', [
            'permissions' => Permission::latest()->paginate(10)
        ]); 
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('permission.create'); 
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            // 'email' => ['required', 'email', 'unique:users'],
            // 'age'   => ['required', 'integer', 'min:18'],
            'name'   => ['required', 'string'],
            'guard_name'   => ['required', 'string'],
        ], [
            // 'email.required' => 'Please enter your email address.',
            // 'email.unique'   => 'This email is already registered.',
            // 'age.min'        => 'You must be at least :min years old.',
            'name'        => 'name is require',
            'guard_name'        => 'guard_name is require',
        ]);
        // dd($validated);
        $permission = new Permission();
        $permission->name =$request->name;
        $permission->guard_name =$request->guard_name;
        $permission->save();
       
        return redirect()->route('permission.index')->withSuccess('New Permission is added successfully.');

    }

    /**
     * Display the specified resource.
     */
    public function show(Permission $permission)
    {
       return view('permission.show', compact('permission'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Permission $permission)
    {
         return view('permission.edit', compact('permission'));
    
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Permission $permission)
    {
        $validated = $request->validate([
            // 'email' => ['required', 'email', 'unique:users'],
            // 'age'   => ['required', 'integer', 'min:18'],
            'name'   => ['required', 'string'],
            'guard_name'   => ['required', 'string', 'min:18'],
        ], [
            // 'email.required' => 'Please enter your email address.',
            // 'email.unique'   => 'This email is already registered.',
            // 'age.min'        => 'You must be at least :min years old.',
            'name'        => 'name is require',
            'guard_name'        => 'guard_name is require',
        ]);
        dd($validated);

        $permission->name = $request->name;
        $permission->guard_name= $request->guard_name;
        $permission->save();

        return redirect()->route('permission.index')->withSuccess('Permission is updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Permission $permission)
    {
        $permission->delete();

        return redirect()->route('permission.index')
                ->withSuccess('Permission is deleted successfully.');
    }
}
