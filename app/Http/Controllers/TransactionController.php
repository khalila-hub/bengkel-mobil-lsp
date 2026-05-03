<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Booking;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index()
    {
        $data = Transaction::with('booking')->latest()->get();
        return view('transaction.index', compact('data'));
    }

    public function create()
    {
        $bookings = Booking::with('user')->get();
        return view('transaction.create', compact('bookings'));
    }

    public function store(Request $request)
    {
        Transaction::create($request->all());
        return redirect()->back()->with('success', 'Transaksi berhasil ditambahkan.');
    }

    public function destroy($id)
    {
        Transaction::findOrFail($id)->delete();
        return back()->with('success', 'Transaksi berhasil dihapus.');
    }

    // Stub methods to satisfy resource route
    public function show($id) { return redirect()->back(); }
    public function edit($id) { return redirect()->back(); }
    public function update(Request $request, $id) { return redirect()->back(); }
}
