@extends('layouts.app')

@section('page_title', 'Dashboard')

@section('content_body')
<div class="card">
    <div class="card-body text-center">
        <h3>Welcome, {{ Auth::user()->first_name ?? 'User' }} 👋</h3>
        <p>You can manage bookings from the left menu.</p>
    </div>
</div>
@stop
