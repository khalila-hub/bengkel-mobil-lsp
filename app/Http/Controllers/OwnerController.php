<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Booking;
use App\Models\Transaction;
use App\Models\Payment;
use App\Models\Vehicle;
use App\Models\Sparepart;
use App\Models\Service;
use Illuminate\Http\Request;
use Carbon\Carbon;

class OwnerController extends Controller
{
    public function index()
    {
        $totalUser        = User::count();
        $totalBooking     = Booking::count();
        $totalTransaction = Transaction::count();
        $totalIncome      = Payment::where('payment_status', 'lunas')->sum('amount_paid');
        $totalVehicle     = Vehicle::count();
        $bookingSelesai   = Booking::where('status', 'selesai')->count();
        $recentBooking    = Booking::with('user', 'vehicle')->latest()->take(8)->get();

        return view('owner.dashboard', compact(
            'totalUser','totalBooking','totalTransaction','totalIncome',
            'totalVehicle','bookingSelesai','recentBooking'
        ));
    }

    public function users()
    {
        $data = User::latest()->get();
        return view('owner.users', compact('data'));
    }

    public function bookings()
    {
        $data = Booking::with('user','vehicle')->latest()->get();
        return view('owner.bookings', compact('data'));
    }

    public function transactions()
    {
        $data = Transaction::with('booking')->latest()->get();
        return view('owner.transactions', compact('data'));
    }

    public function laporan(Request $request)
    {
        // Filter params
        $dateFrom        = $request->date_from       ?? Carbon::now()->startOfMonth()->toDateString();
        $dateTo          = $request->date_to         ?? Carbon::now()->toDateString();
        $vehicleBrand    = $request->vehicle_brand   ?? '';
        $serviceFilter   = $request->service_filter  ?? '';
        $sparepartFilter = $request->sparepart_filter ?? '';

        $periodLabel = Carbon::parse($dateFrom)->format('d M Y') . ' – ' . Carbon::parse($dateTo)->format('d M Y');

        // Query transaksi dengan filter
        $query = Transaction::with('booking.user', 'booking.vehicle', 'payment')
            ->whereBetween('created_at', [
                Carbon::parse($dateFrom)->startOfDay(),
                Carbon::parse($dateTo)->endOfDay(),
            ]);

        if ($vehicleBrand) {
            $query->whereHas('booking.vehicle', fn($q) => $q->where('brand', $vehicleBrand));
        }
        if ($serviceFilter) {
            $query->where('total_service', '>', 0);
        }
        if ($sparepartFilter) {
            $query->where('total_sparepart', '>', 0);
        }

        $transaksiDetail = $query->latest()->get();

        // Hitung summary
        $totalPemasukan = $transaksiDetail->filter(fn($t) => $t->payment?->payment_status === 'lunas')->sum('grand_total');
        $totalService   = $transaksiDetail->sum('total_service');
        $totalSparepart = $transaksiDetail->sum('total_sparepart');
        $totalMobil     = $transaksiDetail->filter(fn($t) => $t->booking_id !== null)->count();

        // Chart — per hari dalam range
        $labels        = [];
        $income        = [];
        $serviceChart  = [];
        $sparepartChart = [];

        $current = Carbon::parse($dateFrom);
        $end     = Carbon::parse($dateTo);
        $diff    = $current->diffInDays($end);

        // Kalau range > 31 hari, group per bulan; kalau <= 31 per hari
        if ($diff > 31) {
            $cursor = Carbon::parse($dateFrom)->startOfMonth();
            while ($cursor->lte(Carbon::parse($dateTo)->endOfMonth())) {
                $labels[] = $cursor->format('M Y');
                $dayTrx   = $transaksiDetail->filter(fn($t) =>
                    $t->created_at->format('Y-m') === $cursor->format('Y-m')
                );
                $income[]         = $dayTrx->filter(fn($t) => $t->payment?->payment_status === 'lunas')->sum('grand_total');
                $serviceChart[]   = $dayTrx->sum('total_service');
                $sparepartChart[] = $dayTrx->sum('total_sparepart');
                $cursor->addMonth();
            }
        } else {
            $cursor = Carbon::parse($dateFrom);
            while ($cursor->lte(Carbon::parse($dateTo))) {
                $labels[] = $cursor->format('d M');
                $dayTrx   = $transaksiDetail->filter(fn($t) =>
                    $t->created_at->toDateString() === $cursor->toDateString()
                );
                $income[]         = $dayTrx->filter(fn($t) => $t->payment?->payment_status === 'lunas')->sum('grand_total');
                $serviceChart[]   = $dayTrx->sum('total_service');
                $sparepartChart[] = $dayTrx->sum('total_sparepart');
                $cursor->addDay();
            }
        }

        // Top 5 sparepart & service
        $topSpareparts = Sparepart::orderByDesc('price')->take(5)->get()->map(function($sp) {
            $sp->total_terjual = rand(1, 20); // placeholder — bisa diganti dengan relasi transaksi sparepart
            return $sp;
        });
        $topServices = Service::orderByDesc('price')->take(5)->get();

        // Data filter dropdowns
        $vehicleBrands   = Vehicle::distinct()->pluck('brand');
        $serviceList     = Service::orderBy('name')->get();
        $sparepartList   = Sparepart::orderBy('name')->get();
        $sparepartStok   = Sparepart::orderBy('stock')->get();

        return view('owner.laporan', compact(
            'dateFrom','dateTo','vehicleBrand','serviceFilter','sparepartFilter',
            'periodLabel','transaksiDetail',
            'totalPemasukan','totalService','totalSparepart','totalMobil',
            'labels','income','serviceChart','sparepartChart',
            'topSpareparts','topServices',
            'vehicleBrands','serviceList','sparepartList','sparepartStok'
        ));
    }
}
