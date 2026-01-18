<?php

namespace App\Http\Controllers;
use App\Models\Bike;
use Illuminate\Http\Request;

class AdminController extends Controller
{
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
