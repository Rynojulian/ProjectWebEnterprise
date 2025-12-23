@extends('adminlte::page')

@section('content_header')
    <h1>Manage Users</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">
        @if(session('status')) <div class="alert alert-success">{{ session('status') }}</div> @endif
        <table class="table table-striped">
            <thead><tr><th>#</th><th>Name</th><th>Email</th><th>Admin</th><th>Actions</th></tr></thead>
            <tbody>
            @foreach($users as $u)
            <tr>
                <td>{{ $u->id }}</td>
                <td>{{ $u->name }}</td>
                <td>{{ $u->email }}</td>
                <td>{{ $u->is_admin ? 'Yes' : 'No' }}</td>
                <td>
                    <a class="btn btn-sm btn-primary" href="{{ route('admin.users.edit', $u->id) }}">Edit</a>
                    <form action="{{ route('admin.users.destroy', $u->id) }}" method="POST" style="display:inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('Delete user?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
            </tbody>
        </table>

        {{ $users->links() }}
    </div>
</div>
@stop
