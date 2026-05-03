<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MekanikController extends Controller
{
    public function index()
    {
        $totalBooking  = Booking::count();
        $pending       = Booking::where('status', 'pending')->count();
        $dikerjakan    = Booking::where('status', 'dikerjakan')->count();
        $selesai       = Booking::where('status', 'selesai')->count();
        $recentBooking = Booking::with('user', 'vehicle')->latest()->take(5)->get();

        return view('mekanik.dashboard', compact(
            'totalBooking', 'pending', 'dikerjakan', 'selesai', 'recentBooking'
        ));
    }

    public function bookingIndex()
    {
        $data = Booking::with('user', 'vehicle')->latest()->get();
        return view('mekanik.booking', compact('data'));
    }

    public function updateStatus(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);
        $booking->update(['status' => $request->status]);
        return back()->with('success', 'Status booking berhasil diupdate.');
    }
}
