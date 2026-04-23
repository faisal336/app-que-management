@extends('layouts.app')
@section('title', 'Edit Service')
@section('page-title', 'Edit Service')

@section('content')
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.services.update', $service) }}">
            @csrf @method('PUT')
            @include('admin.services._form')
            <div class="mt-4">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Update Service</button>
                <a href="{{ route('admin.services.index') }}" class="btn btn-secondary ms-2">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection