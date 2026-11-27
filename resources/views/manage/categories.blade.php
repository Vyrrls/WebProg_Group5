@extends('layouts.app')

@section('content')
    <h2 class="mb-3">Manage Category</h2>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5>Create Category</h5>
                    <form method="POST" action="{{ route('manage.categories.store') }}">
                        @csrf
                        <label class="form-label">Category Name</label>
                        <input type="text" name="name" class="form-control mb-3">
                        <button class="btn btn-pink w-100">Save</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <h5>Category List</h5>
                    <table class="table table-bordered align-middle mb-0">
                        <thead><tr><th>ID</th><th>Name</th><th>Update</th></tr></thead>
                        <tbody>
                            @foreach ($categories as $c)
                                <tr>
                                    <td>{{ $c->code }}</td>
                                    <td>{{ $c->name }}</td>
                                    <td>
                                        <form method="POST" action="{{ route('manage.categories.update', $c) }}" class="d-flex gap-2">
                                            @csrf @method('PUT')
                                            <input type="text" name="name" value="{{ $c->name }}" class="form-control form-control-sm">
                                            <button class="btn btn-pink btn-sm">Save</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
