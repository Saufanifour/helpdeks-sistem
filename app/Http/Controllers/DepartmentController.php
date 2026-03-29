<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Department;

class DepartmentController extends Controller
{
    public function index()
    {
        $departments = Department::latest()->get();
        return view('admin.departments', compact('departments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required'
        ]);

        Department::create([
            'name' => $request->name
        ]);

        return back()->with('success','Department berhasil ditambah');
    }

    public function delete($id)
    {
        Department::findOrFail($id)->delete();
        return back()->with('success','Department dihapus');
    }
}