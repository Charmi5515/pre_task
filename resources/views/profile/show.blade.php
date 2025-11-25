@extends('layouts.app')

@section('page_title', 'Profile')

@section('content_body')
<div class="card">
  <div class="card-header">
    <h4>Edit Profile</h4>
  </div>
  <div class="card-body">
    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('profile.update') }}">
      @csrf

      <div class="form-group">
        <label>First Name</label>
        <input type="text" name="first_name" value="{{ old('first_name',$user->first_name) }}" class="form-control" required>
      </div>

      <div class="form-group">
        <label>Last Name</label>
        <input type="text" name="last_name" value="{{ old('last_name',$user->last_name) }}" class="form-control" required>
      </div>

      <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" value="{{ old('email',$user->email) }}" class="form-control" required>
      </div>

      <div class="form-group">
        <label>Password (leave blank to keep current)</label>
        <input type="password" name="password" class="form-control">
      </div>

      <div class="form-group">
        <label>Confirm Password</label>
        <input type="password" name="password_confirmation" class="form-control">
      </div>

      <button type="submit" class="btn btn-primary">Save</button>
    </form>
  </div>
</div>
@stop
