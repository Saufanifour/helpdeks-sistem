@extends('layouts.app')

@section('title','Export')

@section('content')

<div class="container-fluid">

    <div class="glass-card">

        <h4 class="mb-4 text-primary">Export Data Ticket</h4>

        <form method="GET" action="{{ route('tickets.export.page') }}"
              class="d-flex gap-3 flex-wrap">

            <div>
                <label class="form-label">Pilih Bulan</label>
                <input type="month" name="month" class="form-control" required>
            </div>

            <div class="align-self-end">
                <button class="btn btn-primary">
                    Tampilkan
                </button>
            </div>

        </form>

        @if($selectedMonth)

        <hr>

        <h5>
            Data Bulan
            {{ \Carbon\Carbon::parse($selectedMonth)->translatedFormat('F Y') }}
        </h5>

        <div class="table-responsive mt-3">
            <table class="table table-bordered">
                <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Nama</th>
                    <th>Dept Pelapor</th>
                    <th>Divisi</th>
                    <th>Tujuan</th>
                    <th>Keluhan</th>
                    <th>Deskripsi</th>
                    <th>Status</th>
                </tr>
                </thead>
                <tbody>

                @forelse($reports as $key => $report)
                <tr>
                    <td>{{ $key+1 }}</td>
                    <td>{{ $report->created_at->format('d-m-Y') }}</td>
                    <td>{{ $report->user->name }}</td>
                    <td>{{ $report->user->department->name ?? '-' }}</td>
                    <td>{{ $report->user->division->name ?? '-' }}</td>
                    <td>{{ $report->department->name ?? '-' }}</td>
                    <td>{{ $report->title }}</td>
                    <td>{{ $report->description }}</td>
                    <td>{{ strtoupper($report->status) }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center">Tidak ada data</td>
                </tr>
                @endforelse

                </tbody>
            </table>
        </div>

        @if($reports->count() > 0)
        <a href="{{ route('tickets.export.print',['month'=>request('month')]) }}"
           class="btn btn-success mt-2">
           Export Word
        </a>
        @endif

        @endif

    </div>

</div>

@endsection