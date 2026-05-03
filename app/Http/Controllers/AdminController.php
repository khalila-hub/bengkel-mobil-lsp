<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Vehicle;
use App\Models\Booking;
use App\Models\Transaction;
use App\Models\Sparepart;

class AdminController extends Controller
{
    public function index()
    {
        $totalUser = User::count();
        $totalVehicle = Vehicle::count();
        $totalBooking = Booking::count();
        $totalSparepart = Sparepart::count();
        $totalTransaction = Transaction::count();

        $totalIncome = Transaction::sum('grand_total');

        return view('admin.dashboard', compact(
            'totalUser',
            'totalVehicle',
            'totalBooking',
            'totalSparepart',
            'totalTransaction',
            'totalIncome'
        ));
    }
}