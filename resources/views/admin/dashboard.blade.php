@extends('layouts.app')

@section('title','Dashboard')

@section('content')

<div class="container-fluid">

    <div class="glass-card mb-4">
        <h3 class="fw-bold text-primary">
             {{ auth()->user()->name }} 
        </h3>
        <p class="mb-0 text-secondary">
            Selamat datang di Sistem Helpdesk
        </p>
    </div>

    <div class="row g-4 mb-4">

        <div class="col-md-3">
            <div class="glass-card text-center">
                <h2 class="text-primary">{{ $today }}</h2>
                <small>Laporan Hari Ini</small>
            </div>
        </div>

        <div class="col-md-3">
            <div class="glass-card text-center">
                <h2 class="text-warning">{{ $pending }}</h2>
                <small>Pending</small>
            </div>
        </div>

        <div class="col-md-3">
            <div class="glass-card text-center">
                <h2 class="text-primary">{{ $process }}</h2>
                <small>Diproses</small>
            </div>
        </div>

        <div class="col-md-3">
            <div class="glass-card text-center">
                <h2 class="text-success">{{ $done }}</h2>
                <small>Selesai</small>
            </div>
        </div>

    </div>

    <div class="glass-card">

        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Ticket</th>
                        <th>Keluhan</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentTickets as $ticket)
                        <tr>
                            <td>{{ $ticket->ticket }}</td>
                            <td>{{ $ticket->title }}</td>
                            <td>
                                @if($ticket->status == 'done')
                                    <span class="status-done">Done</span>
                                @elseif($ticket->status == 'process')
                                    <span class="status-process">Process</span>
                                @elseif($ticket->status == 'pending')
                                    <span class="status-pending">Pending</span>
                                @else
                                    <span class="badge bg-secondary">Cancel</span>
                                @endif
                            </td>
                            <td>{{ $ticket->created_at->format('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">
                                Belum ada ticket
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</div>

@endsection