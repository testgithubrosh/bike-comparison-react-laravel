<?php

namespace App\Http\Controllers;
use App\Models\Bike;
use Illuminate\Http\Request;

class BikeController extends Controller
{
      // ===== API METHODS =====
    public function index() {
        return Bike::all();
    }

    public function store(Request $request) {
    //     Bike::create($request->except('_token'));
    // return redirect('/admin/bikes');

    $data = $request->validate([
        'name' => 'required',
        'price' => 'required|integer',
        'interest_rate' => 'required',
        'tenure' => 'required'
    ]);

    Bike::create($data);
    return redirect('/admin/bikes');
    }

    public function show($id) {
        return Bike::findOrFail($id);
    }

    public function update(Request $request, $id) {
        $bike = Bike::findOrFail($id);
        $bike->update($request->all());
        return redirect('/admin/bikes');
    }

    public function destroy($id) {
        Bike::destroy($id);
        return redirect('/admin/bikes');
    }

    // ===== ADMIN PANEL METHODS =====
    public function adminIndex() {
        $bikes = Bike::all();
        return view('admin.bikes', compact('bikes'));
    }

    public function create() {
        return view('admin.create');
    }

    public function edit($id) {
        $bike = Bike::findOrFail($id);
        return view('admin.edit', compact('bike'));
    }
}
