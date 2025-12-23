@extends('adminlte::page')

@section('content_header')
    <h1>Settings</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">
        @if(session('status')) <div class="alert alert-success">{{ session('status') }}</div> @endif
        <form action="{{ route('admin.settings.save') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Similarity Threshold (%)</label>
                <input name="similarity_threshold" value="70" class="form-control" />
            </div>
            <button class="btn btn-success mt-2">Save</button>
        </form>
    </div>
</div>
@stop
