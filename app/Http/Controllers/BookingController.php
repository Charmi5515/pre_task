<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class BookingController extends Controller
{
    // Show booking list
    public function index()
    {
        $bookings = Booking::orderBy('booking_date','desc')->paginate(20);
        return view('bookings.index', compact('bookings'));
    }

    // Show booking create form
    public function create()
    {
        return view('bookings.create');
    }

    // Store booking with overlap check
    public function store(Request $request)
{
    $request->validate([
        'customer_name' => 'required|string|max:255',
        'customer_email' => 'required|email|max:255',
        'booking_date' => 'required|date',
        'booking_type' => 'required|in:full,half,custom',
        'booking_slot' => 'required_if:booking_type,half|nullable|in:first,second',
        'start_time' => 'required_if:booking_type,custom|nullable|date_format:H:i',
        'end_time' => 'required_if:booking_type,custom|nullable|date_format:H:i|after:start_time',
    ]);

    $date = Carbon::parse($request->booking_date)->startOfDay();

    // Compute booking times
    if ($request->booking_type === 'full') {
        $startAt = $date->copy()->setTime(0,0);
        $endAt   = $date->copy()->setTime(23,59,59);
    } elseif ($request->booking_type === 'half') {
        if ($request->booking_slot === 'first') {
            $startAt = $date->copy()->setTime(0,0);
            $endAt   = $date->copy()->setTime(12,0);
        } else { // second half
            $startAt = $date->copy()->setTime(12,0);
            $endAt   = $date->copy()->setTime(23,59,59);
        }
    } else { // custom
        $startAt = Carbon::parse($request->booking_date.' '.$request->start_time);
        $endAt   = Carbon::parse($request->booking_date.' '.$request->end_time);
        if ($endAt->lte($startAt)) {
            throw ValidationException::withMessages(['end_time'=>'End time must be after start time']);
        }
    }

    // Prevent race condition using cache lock
    $lockKey = 'booking:'.$date->format('Y-m-d');
    Cache::lock($lockKey, 10)->block(5, function() use ($request, $startAt, $endAt, $date) {
        DB::transaction(function() use ($request, $startAt, $endAt, $date) {
            
            // Overlap check for the same slot/date
            $overlapQuery = Booking::where('booking_date', $date->toDateString())
                ->where(function($q) use ($startAt, $endAt) {
                    $q->where('start_at','<',$endAt)
                      ->where('end_at','>',$startAt);
                });

            // If half-day, also filter by the same slot
            if ($request->booking_type === 'half') {
                $overlapQuery->where('booking_slot', $request->booking_slot);
            }

            // Check overlap existence
            if ($overlapQuery->exists()) {
                throw ValidationException::withMessages(['booking'=>'Requested time overlaps existing booking']);
            }

            // Create booking
            Booking::create([
                'user_id' => Auth::id(),
                'customer_name' => $request->customer_name,
                'customer_email' => $request->customer_email,
                'booking_date' => $date->toDateString(),
                'booking_type' => $request->booking_type,
                'booking_slot' => $request->booking_slot,
                'start_at' => $startAt,
                'end_at' => $endAt,
            ]);
        });
    });

    return redirect()->route('booking.index')->with('success','Booking created successfully.');
}

    public function destroy($id)
{
    $booking = Booking::findOrFail($id);
    $booking->delete();
    return redirect()->route('booking.index')->with('success', 'Booking deleted successfully!');
}
}
