@extends('layouts.app')

@section('content')

<div class="row justify-content-center mt-3">
    <div class="col-md-8">

        <div class="card">
            <div class="card-header">
                <div class="float-start">
                    Permission Details
                </div>
                <div class="float-end">
                    <a href="{{ route('permission.index') }}" class="btn btn-primary btn-sm">&larr; Back</a>
                </div>
            </div>
            <div class="card-body">

                   
                    </div>

                    <div class="row">
                        <label for="name" class="col-md-4 col-form-label text-md-end text-start"><strong>Name:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $permission->name }}
                        </div>
                          <div class="row">
                        <label for="guard_name" class="col-md-4 col-form-label text-md-end text-start"><strong>Guard_Name:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $permission->guard_name }}
                        </div>
                  
                  

                    
                    </div>

                   
        
            </div>
        </div>
    </div>    
</div>
    
@endsection