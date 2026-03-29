<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Division;

class DivisionController extends Controller
{
    public function index()
    {
        $divisions = Division::latest()->get();
        return view('admin.divisions', compact('divisions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required'
        ]);

        Division::create([
            'name' => $request->name
        ]);

        return back()->with('success','Division berhasil ditambah');
    }

    public function delete($id)
    {
        Division::findOrFail($id)->delete();
        return back()->with('success','Division dihapus');
    }
}