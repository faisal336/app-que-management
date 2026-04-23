@extends('layouts.app')
@section('title', 'Create Branch')
@section('page-title', 'Create Branch')

@section('content')
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.branches.store') }}">
            @csrf
            @include('admin.branches._form')
            <div class="mt-4">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Create Branch</button>
                <a href="{{ route('admin.branches.index') }}" class="btn btn-secondary ms-2">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection