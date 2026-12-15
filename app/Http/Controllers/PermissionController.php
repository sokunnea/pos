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
            'permissions' => Permission::latest()->paginate(3)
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
         {
       $permission = new Permission();
        $permission->name =$request->name;
        $permission->guard_name =$request->guard_name;
       
        return redirect()->route('permission.index')->withSuccess('New Permission is added successfully.');
                
    }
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
         $permission->name = $request->name;
        $permissionn->guard_name= $request->guard_name;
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
