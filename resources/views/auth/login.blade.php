@extends('layouts.app')

@section('content')
    <div class="card mx-auto" style="max-width: 600px">
        <div class="card-body p-4">
            <h3 class="text-center">Login</h3>
            <p class="text-center text-muted">Login as admin or member.</p>
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Email or Username</label>
                    <input type="text" name="login" value="{{ old('login') }}" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control">
                </div>
                <button class="btn btn-pink w-100">Login</button>
            </form>
        </div>
    </div>
@endsection
