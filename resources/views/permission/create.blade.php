@extends('layouts.app')

@section('content')

<div class="row justify-content-center mt-3">
    <div class="col-md-8">

        <div class="card">
            <div class="card-header">
                <div class="float-start">
                    Add New Permission
                </div>
                <div class="float-end">
                    <a href="{{ route('permission.index') }}" class="btn btn-primary btn-sm">&larr; Back</a>
                </div>
            </div>
            <div class="card-body">
                <form action="{{ route('permission.store') }}" method="post">
                    @csrf

                    
                   
                    <div class="mb-3 row">
                        <label for="name" class="col-md-4 col-form-label text-md-end text-start">Name</label>
                        <div class="col-md-6">
                          <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}">
                            @error('name')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label for="guard_name" class="col-md-4 col-form-label text-md-end text-start">Guard Name</label>
                        <div class="col-md-6">
                          <input type="text" class="form-control @error('guard_name') is-invalid @enderror" id="gurad_name" name="guard_name" value="{{ old('guard_name') }}">
                            @error('guard_name')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                    
                    <div class="mb-3 row">
                        <input type="submit" class="col-md-3 offset-md-5 btn btn-primary" value="Add Permission">
                    </div>
                    
                </form>
            </div>
        </div>
    </div>    
</div>
    
@endsection