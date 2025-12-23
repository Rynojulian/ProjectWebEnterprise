@extends('adminlte::page')

@section('content_header')
    <h1>Submission #{{ $submission->id }}</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">
        <h3>{{ $submission->title }}</h3>
        <p>By: {{ $submission->user->name ?? '-' }} | Uploaded: {{ $submission->created_at->toDateTimeString() }}</p>
        <p>Max similarity: <strong>{{ $submission->max_similarity }}%</strong></p>

        <h5>Comparisons</h5>
        <ul>
            @foreach($submission->comparisons as $c)
                <li>{{ $c->filename }} — {{ $c->similarity }}%</li>
            @endforeach
        </ul>

        <form action="{{ route('admin.submissions.setStatus', $submission->id) }}" method="POST" class="form-inline">
            @csrf
            <div class="form-group">
                <select name="status" class="form-control">
                    <option value="pending" {{ $submission->status == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="processed" {{ $submission->status == 'processed' ? 'selected' : '' }}>Processed</option>
                    <option value="approved" {{ $submission->status == 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="rejected" {{ $submission->status == 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
            </div>
            <button class="btn btn-primary ml-2">Set Status</button>
        </form>
    </div>
</div>
@stop
