@extends('layouts.app')

@section('content')
    <div class="card mx-auto" style="max-width: 600px">
        <div class="card-body p-4">
            <h3 class="text-center mb-3">Register</h3>
            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" value="{{ old('username') }}" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="text" name="email" value="{{ old('email') }}" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Address</label>
                    <textarea name="address" rows="3" class="form-control">{{ old('address') }}</textarea>
                </div>
                <button class="btn btn-pink w-100">Register</button>
            </form>
        </div>
    </div>
@endsection
