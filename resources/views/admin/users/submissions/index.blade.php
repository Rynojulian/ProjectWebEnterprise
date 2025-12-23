@extends('adminlte::page')

@section('content_header')
    <h1>Manage Submissions</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">
        @if(session('status')) <div class="alert alert-success">{{ session('status') }}</div> @endif

        <table class="table table-bordered">
            <thead><tr><th>ID</th><th>Title</th><th>User</th><th>Score</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
                @foreach($subs as $s)
                <tr>
                    <td>{{ $s->id }}</td>
                    <td>{{ $s->title }}</td>
                    <td>{{ $s->user->name ?? '-' }}</td>
                    <td>{{ $s->max_similarity }}%</td>
                    <td>{{ $s->status }}</td>
                    <td>
                        <a class="btn btn-sm btn-info" href="{{ route('admin.submissions.show', $s->id) }}">View</a>
                        <form action="{{ route('admin.submissions.destroy', $s->id) }}" method="POST" style="display:inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('Delete submission?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{ $subs->links() }}
    </div>
</div>
@stop
