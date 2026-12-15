@extends('layouts.app')
{{-- @extends('components.layout') --}}

@section('content')
<div class="breadcrumb">
    <li class="breadcrumb-item"><a href="{{ route('home') }}">{{ __('Home') }}</a></li>
    {{-- <li class="breadcrumb-item"><a href="{{ route('customer.index') }}">{{ __('Customer') }}</a></li> --}}
    <li class="breadcrumb-item">{{ __('Customer') }}</li>
</div>

{{-- <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom"> --}}
<div class="row">
    <div class="col-md-12">

        @session('success')
            <div class="alert alert-success" role="alert">
                {{ $value }}
            </div>
        @endsession

        <div class="card">
            <div class="card-header">Customer List</div>
            <div class="card-body">
               @can('category-create')
                    <a href="{{ route('customer.create') }}" class="btn btn-success btn-sm my-2"><i class="bi bi-plus-circle"></i> Add New Customer</a>
                @endcan
                <table class="table table-striped table-bordered">
                    <thead>
                      <tr>
                        <th scope="col">S#</th>
                        <th scope="col">Id</th>
                        <th scope="col">Name</th>
                        <th scope="col">Customer ID</th>
                        <th scope="col">Gender</th>
                        <th scope="col">Address</th>
                        <th scope="col">Phone Number</th>
                        <th scope="col">Type</th>
                      </tr>
                    </thead>
                    <tbody>
                        @forelse ($customers as $customer)
                        
                        <tr>
                            <td scope="row">{{ $loop->iteration }}</td>
                            <td>{{ $customer->id }}</td>                           
                            <td>{{ $customer->name }}</td>                           
                            <td>{{ $customer->customer_id }}</td>
                            <td>{{ $customer->gender }}</td> 
                            <td>{{ $customer->address }}</td>   
                            <td>{{ $customer->phone_number }}</td> 
                            <td>{{ $customer->type }}</td>                          
                            <td>
                                <form action="{{ route('customer.destroy', $customer->id) }}" method="post">
                                    @csrf
                                    @method('DELETE')

                                    <a href="{{ route('customer.show', $customer->id) }}" class="btn btn-warning btn-sm"><i class="bi bi-eye"></i> Show</a>
                                    @can('category-edit')
                                        <a href="{{ route('customer.edit', $customer->id) }}" class="btn btn-primary btn-sm"><i class="bi bi-pencil-square"></i> Edit</a>   
                                    @endcan
                                    @can('category-delete')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Do you want to delete this customer?');"><i class="bi bi-trash"></i> Delete</button>
                                    @endcan
                                </form>
                            </td>
                        </tr>
                        @empty
                            <td colspan="6">
                                <span class="text-danger">
                                    <strong>No Catecory Found!</strong>
                                </span>
                            </td>
                        @endforelse
                    </tbody>
                  </table>

                  {{ $customers->links() }}

            </div>
        </div>
    </div>
</div>
    
@endsection
