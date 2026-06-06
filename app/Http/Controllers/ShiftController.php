<?php

namespace App\Http\Controllers;

use App\Models\Shift;
use Illuminate\Http\Request;

class ShiftController extends Controller
{
    public function index()
    {
        $shifts = Shift::all();
        return view('admin.shifts.index', compact('shifts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'time_in' => 'required',
            'time_out' => 'required',
        ]);
        Shift::create($request->all());
        return back()->with('success', 'Shift berhasil ditambahkan');
    }

    public function update(Request $request, Shift $shift)
    {
        $shift->update($request->all());
        return back()->with('success', 'Shift berhasil diperbarui');
    }

    public function destroy(Shift $shift)
    {
        $shift->delete();
        return back()->with('success', 'Shift berhasil dihapus');
    }
}
