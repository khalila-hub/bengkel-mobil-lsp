<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Vehicle;
use App\Models\Service;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerController extends Controller
{
    public function index()
    {
        $user          = Auth::user();
        $myVehicles    = Vehicle::where('user_id', $user->id)->count();
        $myBookings    = Booking::where('user_id', $user->id)->count();
        $recentBooking = Booking::where('user_id', $user->id)->with('vehicle')->latest()->take(5)->get();

        return view('customer.dashboard', compact('user', 'myVehicles', 'myBookings', 'recentBooking'));
    }

    public function bookingIndex()
    {
        $user  = Auth::user();
        $data  = Booking::where('user_id', $user->id)->with('vehicle')->latest()->get();
        return view('customer.booking', compact('data'));
    }

    public function bookingCreate()
    {
        $user     = Auth::user();
        $vehicles = Vehicle::where('user_id', $user->id)->get();
        $services = Service::all();
        return view('customer.booking_create', compact('vehicles', 'services'));
    }

    public function bookingStore(Request $request)
    {
        $request->validate([
            'vehicle_id'   => 'required',
            'booking_date' => 'required|date',
            'booking_time' => 'required',
            'complaint'    => 'nullable|string',
        ]);

        Booking::create([
            'user_id'      => Auth::id(),
            'vehicle_id'   => $request->vehicle_id,
            'booking_date' => $request->booking_date,
            'booking_time' => $request->booking_time,
            'complaint'    => $request->complaint,
            'status'       => 'pending',
        ]);

        return redirect('/customer/booking')->with('success', 'Booking berhasil dibuat!');
    }

    public function vehicleIndex()
    {
        $user = Auth::user();
        $data = Vehicle::where('user_id', $user->id)->latest()->get();
        return view('customer.vehicle', compact('data'));
    }

    public function vehicleCreate()
    {
        return view('customer.vehicle_create');
    }

    public function vehicleStore(Request $request)
    {
        $request->validate([
            'brand'         => 'required',
            'model'         => 'required',
            'year'          => 'required|digits:4',
            'license_plate' => 'required',
            'color'         => 'required',
        ]);

        Vehicle::create([
            'user_id'       => Auth::id(),
            'brand'         => $request->brand,
            'model'         => $request->model,
            'year'          => $request->year,
            'license_plate' => $request->license_plate,
            'color'         => $request->color,
        ]);

        return redirect('/customer/vehicle')->with('success', 'Kendaraan berhasil ditambahkan!');
    }

    public function struk($transactionId)
    {
        $user        = Auth::user();
        $transaction = \App\Models\Transaction::with('booking.user','booking.vehicle','payment')
            ->whereHas('booking', fn($q) => $q->where('user_id', $user->id))
            ->findOrFail($transactionId);
        return view('customer.struk', compact('transaction'));
    }

}