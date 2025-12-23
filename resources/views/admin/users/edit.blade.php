@extends('adminlte::page')

@section('content_header')
    <h1>Edit User</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
            @csrf @method('PUT')
            <div class="form-group">
                <label>Name</label>
                <input name="name" value="{{ $user->name }}" class="form-control"/>
            </div>
            <div class="form-group">
                <label>Is Admin</label>
                <input type="checkbox" name="is_admin" value="1" {{ $user->is_admin ? 'checked' : '' }}>
            </div>
            <div class="form-group">
                <label>New Password (leave empty to keep)</label>
                <input type="password" name="password" class="form-control"/>
            </div>
            <div class="form-group">
                <label>Confirm Password</label>
                <input type="password" name="password_confirmation" class="form-control"/>
            </div>
            <button class="btn btn-primary mt-2">Save</button>
        </form>
    </div>
</div>
@stop
