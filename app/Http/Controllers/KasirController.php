<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Transaction;
use App\Models\Payment;
use App\Models\Service;
use App\Models\Sparepart;
use Illuminate\Http\Request;

class KasirController extends Controller
{
    public function index()
    {
        $totalTransaksi = Transaction::count();
        $lunas          = Payment::where('payment_status', 'lunas')->count();
        $unpaid         = Payment::where('payment_status', 'unpaid')->count();
        $totalIncome    = Payment::where('payment_status', 'lunas')->sum('amount_paid');
        $recentPayment  = Payment::with('transaction.booking.user')->latest()->take(5)->get();
        $antrian        = Booking::with('user', 'vehicle')->whereDoesntHave('transaction')->latest()->get();
        $spareparts     = Sparepart::orderBy('name')->get();

        return view('kasir.dashboard', compact(
            'totalTransaksi','lunas','unpaid','totalIncome','recentPayment','antrian','spareparts'
        ));
    }

    public function selesaikan(Request $request, $bookingId)
    {
        $request->validate([
            'total_service'   => 'required|numeric|min:0',
            'total_sparepart' => 'nullable|numeric|min:0',
            'payment_method'  => 'required|in:tunai,transfer,midtrans',
        ]);

        $booking = Booking::findOrFail($bookingId);
        if ($booking->transaction) {
            return back()->with('error', 'Transaksi sudah dibuat untuk booking ini.');
        }

        $totalService   = (float) $request->total_service;
        $totalSparepart = (float) ($request->total_sparepart ?? 0);
        $grandTotal     = $totalService + $totalSparepart;

        $transaction = Transaction::create([
            'booking_id'      => $booking->id,
            'total_service'   => $totalService,
            'total_sparepart' => $totalSparepart,
            'grand_total'     => $grandTotal,
        ]);

        if ($request->payment_method === 'midtrans') {
            Payment::create([
                'transaction_id' => $transaction->id,
                'payment_date'   => now()->toDateString(),
                'amount_paid'    => $grandTotal,
                'payment_method' => 'midtrans',
                'payment_status' => 'unpaid',
            ]);
            return redirect()->route('kasir.midtrans.pay', $transaction->id);
        }

        Payment::create([
            'transaction_id' => $transaction->id,
            'payment_date'   => now()->toDateString(),
            'amount_paid'    => $grandTotal,
            'payment_method' => $request->payment_method,
            'payment_status' => 'unpaid',
        ]);

        return back()->with('success', 'Tagihan berhasil dibuat! Total: Rp ' . number_format($grandTotal, 0, ',', '.'));
    }

    public function jualSparepart(Request $request)
    {
        $request->validate([
            'total_sparepart'  => 'required|numeric|min:1',
            'payment_method'   => 'required|in:tunai,transfer,midtrans',
            'sparepart_data'   => 'required|string',
        ]);

        $sparepartData  = json_decode($request->sparepart_data, true);
        $totalSparepart = (float) $request->total_sparepart;

        // Buat transaksi tanpa booking (penjualan langsung)
        $transaction = Transaction::create([
            'booking_id'      => null,
            'total_service'   => 0,
            'total_sparepart' => $totalSparepart,
            'grand_total'     => $totalSparepart,
        ]);

        // Kurangi stok sparepart
        foreach ($sparepartData as $item) {
            $sp = Sparepart::find($item['id']);
            if ($sp) {
                $sp->decrement('stock', $item['qty']);
            }
        }

        if ($request->payment_method === 'midtrans') {
            Payment::create([
                'transaction_id' => $transaction->id,
                'payment_date'   => now()->toDateString(),
                'amount_paid'    => $totalSparepart,
                'payment_method' => 'midtrans',
                'payment_status' => 'unpaid',
            ]);
            return redirect()->route('kasir.midtrans.pay', $transaction->id);
        }

        Payment::create([
            'transaction_id' => $transaction->id,
            'payment_date'   => now()->toDateString(),
            'amount_paid'    => $totalSparepart,
            'payment_method' => $request->payment_method,
            'payment_status' => 'lunas',
        ]);

        return back()->with('success', 'Penjualan sparepart berhasil! Total: Rp ' . number_format($totalSparepart, 0, ',', '.'));
    }

    public function midtransPay($transactionId)
    {
        $transaction = Transaction::with('booking.user')->findOrFail($transactionId);
        $payment     = Payment::where('transaction_id', $transactionId)->where('payment_status', 'unpaid')->firstOrFail();

        \Midtrans\Config::$serverKey    = config('midtrans.server_key');
        \Midtrans\Config::$isProduction = config('midtrans.is_production', false);
        \Midtrans\Config::$isSanitized  = true;
        \Midtrans\Config::$is3ds        = true;

        $itemDetails = [];
        if ($transaction->total_service > 0) {
            $itemDetails[] = ['id' => 'service-'.$transaction->id, 'price' => (int)$transaction->total_service, 'quantity' => 1, 'name' => 'Biaya Service'];
        }
        if ($transaction->total_sparepart > 0) {
            $itemDetails[] = ['id' => 'sparepart-'.$transaction->id, 'price' => (int)$transaction->total_sparepart, 'quantity' => 1, 'name' => 'Biaya Sparepart'];
        }

        $params = [
            'transaction_details' => [
                'order_id'     => 'TRX-'.$transaction->id.'-'.time(),
                'gross_amount' => (int)$transaction->grand_total,
            ],
            'customer_details' => [
                'first_name' => $transaction->booking?->user?->name ?? 'Customer',
                'email'      => $transaction->booking?->user?->email ?? 'customer@luxdrive.com',
            ],
            'item_details' => $itemDetails,
        ];

        $snapToken = \Midtrans\Snap::getSnapToken($params);
        return view('kasir.midtrans_pay', compact('transaction', 'payment', 'snapToken'));
    }

    public function midtransNotification(Request $request)
    {
        \Midtrans\Config::$serverKey    = config('midtrans.server_key');
        \Midtrans\Config::$isProduction = config('midtrans.is_production', false);

        $notification = new \Midtrans\Notification();
        $orderId      = $notification->order_id;
        $txStatus     = $notification->transaction_status;
        $paymentType  = $notification->payment_type;
        $fraudStatus  = $notification->fraud_status;

        $parts         = explode('-', $orderId);
        $transactionId = $parts[1] ?? null;
        if (!$transactionId) return response('Invalid', 400);

        $payment = Payment::where('transaction_id', $transactionId)->first();
        if (!$payment) return response('Not found', 404);

        if ($txStatus == 'capture') {
            $payment->payment_status = ($fraudStatus == 'accept') ? 'lunas' : 'unpaid';
        } elseif ($txStatus == 'settlement') {
            $payment->payment_status = 'lunas';
        } elseif (in_array($txStatus, ['cancel', 'deny', 'expire'])) {
            $payment->payment_status = 'unpaid';
        }

        $payment->payment_method = $paymentType ?? 'midtrans';
        $payment->payment_date   = now()->toDateString();
        $payment->save();

        return response('OK', 200);
    }

    public function midtransFinish()
    {
        return redirect('/kasir')->with('success', 'Pembayaran Midtrans berhasil!');
    }

    public function transactionIndex()
    {
        $data = Transaction::with('booking.user', 'payment')->latest()->get();
        return view('kasir.transaction', compact('data'));
    }

    public function transactionCreate()
    {
        $bookings = Booking::with('user')->where('status', 'selesai')->get();
        return view('kasir.transaction_create', compact('bookings'));
    }

    public function transactionStore(Request $request)
    {
        Transaction::create($request->only(['booking_id','total_service','total_sparepart','grand_total']));
        return redirect('/kasir/transaction')->with('success', 'Transaksi berhasil disimpan.');
    }

    public function bayar(Request $request, $transactionId)
    {
        $transaction = Transaction::findOrFail($transactionId);
        $payment     = Payment::where('transaction_id', $transaction->id)->where('payment_status','unpaid')->first();
        if (!$payment) return back()->with('error', 'Transaksi ini sudah lunas.');

        $payment->update([
            'payment_status' => 'lunas',
            'payment_method' => $request->payment_method ?? 'tunai',
            'payment_date'   => now()->toDateString(),
        ]);

        return redirect('/kasir/payment')->with('success', 'Pembayaran berhasil! Transaksi telah lunas.');
    }

    public function paymentIndex()
    {
        $data = Payment::with('transaction.booking.user')->where('payment_status','lunas')->latest()->get();
        return view('kasir.payment', compact('data'));
    }
}
