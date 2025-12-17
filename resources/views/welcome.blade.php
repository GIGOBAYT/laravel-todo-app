@extends('layouts.app')

@section('title', 'Welcome')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 text-center">
        <h1 class="mb-4">Welcome to To-Do List</h1>
        <p class="lead mb-4">Organize your tasks efficiently with our simple To-Do List application.</p>
        
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title">Features:</h5>
                <ul class="list-unstyled">
                    <li>✓ Create and manage tasks</li>
                    <li>✓ Mark tasks as completed</li>
                    <li>✓ Live search functionality</li>
                    <li>✓ Personal task lists</li>
                </ul>
            </div>
        </div>
        
        <div class="d-grid gap-2 d-md-block">
            <a href="{{ route('login') }}" class="btn btn-primary btn-lg me-2">
                <i class="bi bi-box-arrow-in-right"></i> Login
            </a>
            <a href="{{ route('register') }}" class="btn btn-outline-primary btn-lg">
                <i class="bi bi-person-plus"></i> Register
            </a>
        </div>
    </div>
</div>
@endsection
