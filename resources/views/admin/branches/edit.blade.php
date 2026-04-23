@extends('layouts.app')
@section('title', 'Edit Branch')
@section('page-title', 'Edit Branch')

@section('content')
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.branches.update', $branch) }}">
            @csrf @method('PUT')
            @include('admin.branches._form')
            <div class="mt-4">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg me-1"></i>Update Branch</button>
                <a href="{{ route('admin.branches.index') }}" class="btn btn-secondary ms-2">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection