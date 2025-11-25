@extends('adminlte::page')

@section('title', 'Dashboard')

@section('adminlte_sidebar')
    <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
            <li class="nav-item">
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-tachometer-alt"></i>
                    <p>Dashboard</p>
                </a>
            </li>

            <li class="nav-header">BOOKING MANAGEMENT</li>
            <li class="nav-item">
                <a href="{{ route('booking.create') }}" class="nav-link {{ request()->is('booking/create') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-plus-circle"></i>
                    <p>Add Booking</p>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('booking.index') }}" class="nav-link {{ request()->is('booking/list') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-list"></i>
                    <p>Booking List</p>
                </a>
            </li>
        </ul>
    </nav>
@stop

@section('adminlte_navbar')
    <ul class="navbar-nav ml-auto">
        <li class="nav-item dropdown user-menu">
            <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">
                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->first_name ?? 'User') }}" 
                     class="user-image img-circle elevation-2" alt="User Image">
                <span class="d-none d-md-inline">{{ Auth::user()->first_name ?? 'User' }}</span>
            </a>
            <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                <li class="user-header bg-primary">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->first_name ?? 'User') }}" 
                         class="img-circle elevation-2" alt="User Image">
                    <p>
                        {{ Auth::user()->first_name ?? 'User' }} {{ Auth::user()->last_name ?? '' }}
                        <small>{{ Auth::user()->email }}</small>
                    </p>
                </li>
                <li class="user-footer">
                    <a href="{{ route('profile.show') }}" class="btn btn-default btn-flat">Profile</a>
                    <a href="#" class="btn btn-default btn-flat float-right"
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        Logout
                    </a>
                    <form id="logout-form" method="POST" action="{{ route('logout') }}" class="d-none">
                        @csrf
                    </form>
                </li>
            </ul>
        </li>
    </ul>
@stop

@section('content_header')
    <h1>@yield('page_title', 'Dashboard')</h1>
@stop

@section('content')
    @yield('content_body')
@stop
