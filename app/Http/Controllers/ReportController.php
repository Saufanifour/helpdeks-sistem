<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Report;

class ReportController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'department_id' => 'required',
            'title' => 'required',
            'category' => 'required',
            'description' => 'required',
            'attachment' => 'nullable|image|max:2048'
        ]);

        $filePath = null;

        if ($request->hasFile('attachment')) {
            $filePath = $request->file('attachment')
                                ->store('attachments', 'public');
        }

        // BUAT REPORT DULU
        $report = Report::create([
            'user_id' => Auth::id(),
            'department_id' => $request->department_id,
            // DIVISION OTOMATIS DARI USER
            'division_id' => Auth::user()->division_id,
            'title' => $request->title,
            'category' => $request->category,
            'description' => $request->description,
            'attachment' => $filePath,
            'status' => 'pending'
        ]);

        // BUAT NOMOR TICKET
        $report->ticket = 'HD-' . str_pad($report->id, 5, '0', STR_PAD_LEFT);
        $report->save();

        return back()->with('success', 'Laporan berhasil dikirim');
    }

    public function destroy($id)
    {
        $report = Report::where('id', $id)
                        ->where('user_id', Auth::id())
                        ->firstOrFail();

        $report->update([
            'status' => 'cancel'
        ]);

        return back()->with('success', 'Laporan dibatalkan');
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,process,done,cancel'
        ]);

        $report = Report::findOrFail($id);

        $report->update([
            'status' => $request->status
        ]);

        return back()->with('success', 'Status berhasil diupdate');
    }
}