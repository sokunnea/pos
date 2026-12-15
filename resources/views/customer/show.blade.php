@extends('layouts.app')

@section('content')

<div class="row justify-content-center mt-3">
    <div class="col-md-8">

        <div class="card">
            <div class="card-header">
                <div class="float-start">
                    Customer
                </div>
                <div class="float-end">
                    <a href="{{ route('customer.index') }}" class="btn btn-primary btn-sm">&larr; Back</a>
                </div>
            </div>
            <div class="card-body">

                   
                    </div>

                    <div class="row">
                        <label for="customer" class="col-md-4 col-form-label text-md-end text-start"><strong>Name:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $customer->name }}
                        </div>
                         <div class="row">
                        <label for="customer" class="col-md-4 col-form-label text-md-end text-start"><strong>customer_id:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $customer->customer_id }}
                        </div>
                         <div class="row">
                        <label for="customer" class="col-md-4 col-form-label text-md-end text-start"><strong>Gender:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $customer->gender }}
                        </div>
                         <div class="row">
                        <label for="customer" class="col-md-4 col-form-label text-md-end text-start"><strong>Address:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $customer->address }}
                        </div>
                         <div class="row">
                        <label for="customer" class="col-md-4 col-form-label text-md-end text-start"><strong>Phone Number:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $customer->phone_number }}
                        </div>
                         <div class="row">
                        <label for="customer" class="col-md-4 col-form-label text-md-end text-start"><strong>Type:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $customer->type }}
                        </div>
                  

                    
                    </div>

                   
        
            </div>
        </div>
    </div>    
</div>
    
@endsection