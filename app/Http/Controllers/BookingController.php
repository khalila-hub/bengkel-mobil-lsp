<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index()
    {
        $data = Booking::with('user','vehicle')->latest()->get();
        return view('booking.index', compact('data'));
    }

    public function create()
    {
        $users = User::all();
        $vehicles = Vehicle::all();
        return view('booking.create', compact('users','vehicles'));
    }

    public function store(Request $request)
    {
        // VALIDASI (BIAR GA ERROR)
        $request->validate([
            'user_id' => 'required',
            'vehicle_id' => 'required',
            'booking_date' => 'required',
            'booking_time' => 'required',
            'status' => 'required'
        ]);

        Booking::create($request->all());

        // 🔥 FIX REDIRECT
        return redirect('/admin/booking')->with('success', 'Booking berhasil ditambahkan');
    }

    public function edit($id)
    {
        $data = Booking::findOrFail($id);
        $users = User::all();
        $vehicles = Vehicle::all();

        return view('booking.edit', compact('data','users','vehicles'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'user_id' => 'required',
            'vehicle_id' => 'required',
            'booking_date' => 'required',
            'booking_time' => 'required',
            'status' => 'required'
        ]);

        Booking::findOrFail($id)->update($request->all());

        return redirect('/admin/booking')->with('success', 'Booking berhasil diupdate');
    }

    public function destroy($id)
    {
        Booking::findOrFail($id)->delete();

        return back()->with('success', 'Booking berhasil dihapus');
    }
}