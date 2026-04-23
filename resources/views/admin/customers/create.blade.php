@extends('layouts.app')
@section('title', 'Add Customer')
@section('page-title', 'Add Customer')

@section('content')
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.customers.store') }}">
            @csrf
            @include('admin.customers._form')
            <div class="mt-4">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Create Customer</button>
                <a href="{{ route('admin.customers.index') }}" class="btn btn-secondary ms-2">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection