<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index(){
        $data = Service::all();
        return view('service.index', compact('data'));
    }

    public function create(){
        return view('service.create');
    }

    public function store(Request $request){
        Service::create($request->all());
        return redirect()->route('service.index');
    }

    public function edit($id){
        $data = Service::find($id);
        return view('service.edit', compact('data'));
    }

    public function update(Request $request, $id){
        Service::find($id)->update($request->all());
        return redirect()->route('service.index');
    }

    public function destroy($id){
        Service::find($id)->delete();
        return back();
    }
}