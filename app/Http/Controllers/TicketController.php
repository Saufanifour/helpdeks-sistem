<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\Department;
use Illuminate\Http\Request;
use Carbon\Carbon;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Auth;

class TicketController extends Controller
{
   public function index(Request $request)
{
    $user = Auth::user();

    $query = Report::with([
        'user.department',
        'user.division',
        'department'
    ]);

    // STAFF → hanya lihat department dia
    if ($user->role == 'staff') {
        $query->where('department_id', $user->department_id);
    }

    // ADMIN → bisa filter department
    if ($user->role == 'admin' && $request->department_id) {
        $query->where('department_id', $request->department_id);
    }

    $tickets = $query->latest()->paginate(10);
    $departments = Department::all();

    //  HITUNG TICKET BARU
    $pendingCount = Report::where('status','pending')->count();

    return view('admin.ticket', compact('tickets','departments','pendingCount'));
}
    public function take($id)
    {
        $user = Auth::user();

        $query = Report::where('id', $id);

        // Kalau staff → cuma boleh ambil dept dia
        if ($user->role == 'staff') {
            $query->where('department_id', $user->department_id);
        }

        $ticket = $query->firstOrFail();

        // Cegah ambil kalau bukan pending
        if ($ticket->status !== 'pending') {
            return back()->with('error', 'Ticket tidak bisa diambil');
        }

        $ticket->update([
            'status' => 'process',
            'assigned_to' => $user->id
        ]);

        return back()->with('success', 'Ticket berhasil diambil');
    }

    public function done($id)
    {
        $user = Auth::user();

        $query = Report::where('id', $id);

        if ($user->role == 'staff') {
            $query->where('department_id', $user->department_id)
                  ->where('assigned_to', $user->id);
        }

        $ticket = $query->firstOrFail();

        // Cegah selesai kalau bukan process
        if ($ticket->status !== 'process') {
            return back()->with('error', 'Ticket belum diproses');
        }

        $ticket->update([
            'status' => 'done'
        ]);

        return back()->with('success', 'Ticket berhasil diselesaikan');
    }

    // ==========================
    // EXPORT PREVIEW PAGE
    // ==========================
    public function exportPage(Request $request)
    {
        $user = Auth::user();
        $reports = collect();
        $selectedMonth = null;

        if ($request->month) {

            $selectedMonth = Carbon::parse($request->month);

            $query = Report::with('user');

            // Staff → hanya dept dia
            if ($user->role == 'staff') {
                $query->where('department_id', $user->department_id);
            }

            $query->whereMonth('created_at', $selectedMonth->month)
                  ->whereYear('created_at', $selectedMonth->year);

            $reports = $query->orderBy('created_at','asc')->get();
        }

        return view('admin.export', compact('reports','selectedMonth'));
    }

    // ==========================
    // EXPORT WORD
    // ==========================
    public function exportPrint(Request $request)
    {
        $request->validate([
            'month' => 'required'
        ]);

        $user = Auth::user();
        $selectedMonth = Carbon::parse($request->month);

        $query = Report::with('user');

        if ($user->role == 'staff') {
            $query->where('department_id', $user->department_id);
        }

        $query->whereMonth('created_at', $selectedMonth->month)
              ->whereYear('created_at', $selectedMonth->year);

        $reports = $query->orderBy('created_at','asc')->get();

        $phpWord = new PhpWord();
        $section = $phpWord->addSection();

        $section->addText(
            'LAPORAN KELUHAN BULAN ' . strtoupper($selectedMonth->translatedFormat('F Y')),
            ['bold' => true, 'size' => 16],
            ['alignment' => 'center']
        );

        $section->addTextBreak(2);

        $phpWord->addTableStyle('ReportTable', [
            'borderSize' => 6,
            'borderColor' => '999999',
            'cellMargin' => 80
        ]);

        $table = $section->addTable('ReportTable');

        // HEADER
        $table->addRow();
        $headers = [
            'No',
            'Tanggal',
            'Nama',
            'Judul',
            'Deskripsi',
            'Kategori',
            'Status'
        ];

        foreach ($headers as $header) {
            $table->addCell(2000)->addText($header, ['bold' => true]);
        }

        $no = 1;

        foreach ($reports as $report) {

            $table->addRow();

            $table->addCell(800)->addText($no++);
            $table->addCell(1500)->addText($report->created_at->format('d-m-Y'));
            $table->addCell(2000)->addText($report->user->name);
            $table->addCell(2500)->addText($report->title);
            $table->addCell(3500)->addText($report->description);
            $table->addCell(1200)->addText($report->category);
            $table->addCell(1200)->addText(strtoupper($report->status));
        }

        $section->addTextBreak(2);
        $section->addText('Total Keluhan: ' . $reports->count(), ['bold' => true]);

        $fileName = 'Laporan-'.$selectedMonth->format('m-Y').'.docx';
        $tempFile = tempnam(sys_get_temp_dir(), 'word');

        IOFactory::createWriter($phpWord, 'Word2007')->save($tempFile);

        return Response::download($tempFile, $fileName)->deleteFileAfterSend(true);
    }

    
}