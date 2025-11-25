@extends('adminlte::page')

@section('title', 'Create Booking')

@section('content_header')
    <h1>Create Booking</h1>
@stop

@section('content')
<div class="card">
  <div class="card-body">

    <form method="POST" action="{{ route('booking.store') }}">
    @csrf

      <div class="form-group">
        <label>Customer Name</label>
        <input type="text" class="form-control @error('customer_name') is-invalid @enderror" name="customer_name" value="{{ old('customer_name') }}" required>
        @error('customer_name') <span class="text-danger small">{{ $message }}</span> @enderror
      </div>

      <div class="form-group">
        <label>Customer Email</label>
        <input type="email" class="form-control @error('customer_email') is-invalid @enderror" name="customer_email" value="{{ old('customer_email') }}" required>
        @error('customer_email') <span class="text-danger small">{{ $message }}</span> @enderror
      </div>

      <div class="form-group">
        <label>Booking Date</label>
        <input type="date" class="form-control @error('booking_date') is-invalid @enderror" name="booking_date" value="{{ old('booking_date') }}" required>
        @error('booking_date') <span class="text-danger small">{{ $message }}</span> @enderror
      </div>

      <div class="form-group">
        <label>Booking Type</label>
        <select id="booking_type" name="booking_type" class="form-control @error('booking_type') is-invalid @enderror" required>
          <option value="">Select Type</option>
          <option value="full" {{ old('booking_type') == 'full' ? 'selected' : '' }}>Full Day</option>
          <option value="half" {{ old('booking_type') == 'half' ? 'selected' : '' }}>Half Day</option>
          <option value="custom" {{ old('booking_type') == 'custom' ? 'selected' : '' }}>Custom</option>
        </select>
        @error('booking_type') <span class="text-danger small">{{ $message }}</span> @enderror
      </div>

      <div class="form-group" id="slot_div" style="display:none;">
        <label>Booking Slot</label>
        <select name="booking_slot" class="form-control">
          <option value="">Select Slot</option>
          <option value="first" {{ old('booking_slot') == 'first' ? 'selected' : '' }}>First Half</option>
          <option value="second" {{ old('booking_slot') == 'second' ? 'selected' : '' }}>Second Half</option>
        </select>
      </div>

      <div id="time_div" style="display:none;">
        <div class="form-group">
          <label>Start Time</label>
          <input type="time" name="start_time" value="{{ old('start_time') }}" class="form-control">
        </div>
        <div class="form-group">
          <label>End Time</label>
          <input type="time" name="end_time" value="{{ old('end_time') }}" class="form-control">
        </div>
      </div>

      <div class="card-footer">
        <button type="submit" class="btn btn-success">Save Booking</button>
        <a href="{{ route('booking.index') }}" class="btn btn-secondary">Back to List</a>
      </div>

    </form>

  </div>
</div>
@stop

@section('css')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
@stop

@section('js')
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<script>
  function toggleFields(){
    const type = document.getElementById('booking_type').value;
    document.getElementById('slot_div').style.display = (type === 'half') ? 'block' : 'none';
    document.getElementById('time_div').style.display = (type === 'custom') ? 'block' : 'none';
  }
  document.getElementById('booking_type').addEventListener('change', toggleFields);
  toggleFields();

 @if(session('success'))
    toastr.success("{{ session('success') }}");
  @endif

  @if($errors->any())
    @foreach($errors->all() as $error)
      toastr.error("{{ $error }}");
    @endforeach
  @endif
</script>
@stop
