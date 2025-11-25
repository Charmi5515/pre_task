@extends('adminlte::page')

@section('title', 'Booking List')

@section('content_header')
    <h1>All Bookings</h1>
@stop

@section('content')
@if(session('success'))
  <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h3 class="card-title">Booking Records</h3>
    <a href="{{ route('booking.create') }}" class="btn btn-primary btn-sm" style="position:relative; left:489px;">+ Add Booking</a>
  </div>

  <div class="card-body">
    <table id="bookingTable" class="table table-bordered table-striped">
      <thead>
        <tr>
          <th>#</th>
          <th>Customer Name</th>
          <th>Email</th>
          <th>Booking Date</th>
          <th>Type</th>
          <th>Slot</th>
          <th>Start</th>
          <th>End</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @foreach($bookings as $booking)
          <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $booking->customer_name }}</td>
            <td>{{ $booking->customer_email }}</td>
            <td>{{ \Carbon\Carbon::parse($booking->booking_date)->format('d M Y') }}</td>
            <td>
              @if($booking->booking_type == 'full') Full Day
              @elseif($booking->booking_type == 'half') Half Day
              @else Custom
              @endif
            </td>
            <td>{{ ucfirst($booking->booking_slot) ?? '-' }}</td>
     <td>
    {{ $booking->start_at ? \Carbon\Carbon::parse($booking->start_at)->format('h:i A') : '-' }}
</td>
<td>
    {{ $booking->end_at ? \Carbon\Carbon::parse($booking->end_at)->format('h:i A') : '-' }}
</td>


            <td>
              <form action="{{ route('booking.destroy', $booking->id) }}" method="POST" style="display:inline-block;">
                @csrf
                @method('DELETE')
                <button type="submit" onclick="return confirm('Are you sure to delete this booking?')" class="btn btn-danger btn-sm">Delete</button>
              </form>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@stop

@section('css')
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.5/css/dataTables.bootstrap5.min.css">
@stop

@section('js')
  <script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/1.13.5/js/dataTables.bootstrap5.min.js"></script>

  <script>
    $(document).ready(function() {
        $('#bookingTable').DataTable({
          "pageLength": 10,
          "order": [[ 0, "desc" ]]
        });
    });
  </script>
@stop
