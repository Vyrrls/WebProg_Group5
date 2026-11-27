@extends('layouts.app')

@section('content')
    <div class="card mx-auto" style="max-width: 600px">
        <div class="card-body p-4">
            <h3 class="text-center mb-3">Profile</h3>
            <form method="POST" action="{{ route('profile.update') }}">
                @csrf @method('PUT')
                <div class="mb-3">
                    <label class="form-label">Role</label>
                    <input type="text" value="{{ ucfirst($user->role) }}" class="form-control" disabled>
                </div>
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" value="{{ old('username', $user->username) }}" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="text" name="email" value="{{ old('email', $user->email) }}" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Address</label>
                    <textarea name="address" rows="3" class="form-control">{{ old('address', $user->address) }}</textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">New Password <small class="text-muted">(optional)</small></label>
                    <input type="password" name="password" class="form-control">
                </div>
                <button class="btn btn-pink w-100">Update Profile</button>
            </form>
        </div>
    </div>
@endsection
