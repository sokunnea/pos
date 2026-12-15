<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomertController
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       return view('customer.index', [
            'customers' => Customer::latest()->paginate(3)
        ]); 
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('customer.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       $customer = new Customer();
        $customer->name =$request->name;
        $customer->customer_id =$request->customer_id;
        $customer->gender =$request->gender;
        $customer->address =$request->address;
        $customer->phone_number =$request->phone_number;
        $customer->type =$request->type;
        $customer->save();

        return redirect()->route('customer.index')->withSuccess('New Customer is added successfully.');
                
    }

    /**
     * Display the specified resource.
     */
    public function show(Customer $customer)
    {
         return view('customer.show', compact('customer'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Customer $customer)
    {
         return view('customer.edit', compact('customer'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Customer $customer)
    {
        // $customer->update($request->validated());
        
        $customer->name = $request->name;
        $customer->customer_id = $request->customer_id;
        $customer->gender = $request->gender;
        $customer->address = $request->address;
        $customer->phone_number = $request->phone_number;
         $customer->type = $request->type;
          


        $customer->save();


        return redirect()->route('customer.index')->withSuccess('Customer is updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Customer $customer)
    {
         $customer->delete();

        return redirect()->route('customer.index')
                ->withSuccess('Customer is deleted successfully.');
    }
}
