@extends('layouts.app')
{{-- @extends('components.layout') --}}

@section('content')
<div class="breadcrumb">
    <li class="breadcrumb-item"><a href="{{ route('home') }}">{{ __('Home') }}</a></li>
    {{-- <li class="breadcrumb-item"><a href="{{ route('permission.index') }}">{{ __('Permission') }}</a></li> --}}
    <li class="breadcrumb-item">{{ __('Permission') }}</li>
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
            <div class="card-header">Permission List</div>
            <div class="card-body">
                @can('permission-create')
                    <a href="{{ route('permission.create') }}" class="btn btn-success btn-sm my-2"><i class="bi bi-plus-circle"></i> Add New Permission</a>
                @endcan
                <table class="table table-striped table-bordered">
                    <thead>
                      <tr>
                        <th scope="col">S#</th>
                        <th scope="col">Name</th>
                        <th scope="col">Guard_Name</th>
                      </tr>
                    </thead>
                    <tbody>
                        @forelse ($permissions as $permission)
                        <tr>
                            <td scope="row">{{ $loop->iteration }}</td>
                            <td>{{ $permission->name }}</td>                           
                            <td>
                                <form action="{{ route('permission.destroy', $permission->id) }}" method="post">
                                    @csrf
                                    @method('DELETE')

                                    <a href="{{ route('permission.show', $permission->id) }}" class="btn btn-warning btn-sm"><i class="bi bi-eye"></i> Show</a>
                                    @can('permission-edit')
                                        <a href="{{ route('permission.edit', $permission->id) }}" class="btn btn-primary btn-sm"><i class="bi bi-pencil-square"></i> Edit</a>   
                                    @endcan
                                    @can('permission-delete')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Do you want to delete this permission?');"><i class="bi bi-trash"></i> Delete</button>
                                    @endcan
                                </form>
                            </td>
                        </tr>
                        @empty
                            <td colspan="6">
                                <span class="text-danger">
                                    <strong>No Permission Found!</strong>
                                </span>
                            </td>
                        @endforelse
                    </tbody>
                  </table>

                  {{ $permissions->links() }}

            </div>
        </div>
    </div>
</div>
    
@endsection
