<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Transaction;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index(){
        $data = Payment::with('transaction')->get();
        return view('payment.index', compact('data'));
    }

    public function create(){
        $transactions = Transaction::all();
        return view('payment.create', compact('transactions'));
    }

    public function store(Request $request){
        Payment::create($request->all());
        return redirect()->route('payment.index');
    }

    public function edit($id){
        $data = Payment::find($id);
        $transactions = Transaction::all();
        return view('payment.edit', compact('data','transactions'));
    }

    public function update(Request $request, $id){
        Payment::find($id)->update($request->all());
        return redirect()->route('payment.index');
    }

    public function destroy($id){
        Payment::find($id)->delete();
        return back();
    }
}