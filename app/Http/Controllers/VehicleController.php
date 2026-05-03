<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\User;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    public function index()
    {
        $data = Vehicle::with('user')->latest()->get();
        return view('vehicle.index', compact('data'));
    }

    public function create()
    {
        $users = User::all();
        return view('vehicle.create', compact('users'));
    }

    public function store(Request $request)
    {
        Vehicle::create($request->all());
        return redirect('/admin/vehicle')->with('success', 'Kendaraan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $data  = Vehicle::findOrFail($id);
        $users = User::all();
        return view('vehicle.edit', compact('data', 'users'));
    }

    public function update(Request $request, $id)
    {
        Vehicle::findOrFail($id)->update($request->all());
        return redirect('/admin/vehicle')->with('success', 'Kendaraan berhasil diupdate.');
    }

    public function destroy($id)
    {
        Vehicle::findOrFail($id)->delete();
        return back()->with('success', 'Kendaraan berhasil dihapus.');
    }
}
