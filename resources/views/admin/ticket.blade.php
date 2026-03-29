@extends('layouts.app')

@section('title','Tickets')

@section('content')

<div class="container-fluid">

    <div class="glass-card">

        <h4 class="mb-3 text-primary">Daftar Ticket</h4>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Ticket</th>
                        <th>Customer</th>
                        <th>Keluhan</th>
                        <th>Tujuan Laporan</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>

                    @foreach($tickets as $ticket)

                    <!-- ROW UTAMA -->
                    <tr onclick="toggleDetail('detail{{ $ticket->id }}')" style="cursor:pointer;">
                        <td>
                            <strong class="text-primary">{{ $ticket->ticket }}</strong>

                            @if($ticket->status == 'pending')
                            <span class="badge bg-danger ms-1">NEW</span>
                            @endif

                        </td>

                        <td>
                            <strong>{{ $ticket->user->name }}</strong><br>
                            <small class="text-muted">{{ $ticket->user->email }}</small><br>
                            <small>
                                {{ $ticket->user->department->name ?? '-' }} -
                                {{ $ticket->user->division->name ?? '-' }}
                            </small>
                        </td>

                        <td>
                            <strong>{{ $ticket->title }}</strong>
                        </td>

                        <td>
                            {{ $ticket->department->name ?? '-' }}
                        </td>

                        <td>
                            @if($ticket->status == 'done')
                            <span class="badge bg-success">Done</span>
                            @elseif($ticket->status == 'process')
                            <span class="badge bg-primary">Process</span>
                            @elseif($ticket->status == 'pending')
                            <span class="badge bg-warning text-dark">Pending</span>
                            @else
                            <span class="badge bg-secondary">Cancel</span>
                            @endif
                        </td>
                    </tr>

                    <!-- DETAIL -->
                    <tr id="detail{{ $ticket->id }}" style="display:none;">
                        <td colspan="5">
                            <div class="p-3 border rounded bg-light">

                                <h6 class="text-primary mb-3">Detail Ticket</h6>

                                <div class="row">
                                    <div class="col-md-6">
                                        <strong>Keluhan</strong>
                                        <p>{{ $ticket->title }}</p>

                                        <strong>Deskripsi</strong>
                                        <p>{{ $ticket->description }}</p>
                                    </div>

                                    <div class="col-md-6">
                                        <strong>Customer</strong>
                                        <p>
                                            {{ $ticket->user->name }} <br>
                                            {{ $ticket->user->department->name ?? '-' }} -
                                            {{ $ticket->user->division->name ?? '-' }}
                                        </p>

                                        <strong>Tujuan Laporan</strong>
                                        <p>{{ $ticket->department->name ?? '-' }}</p>

                                        {{-- 🔥 TAMBAHAN ATTACHMENT --}}
                                        <strong>Lampiran</strong><br>

                                        @if($ticket->attachment)
                                        <img src="{{ asset('storage/'.$ticket->attachment) }}"
                                            alt="Lampiran"
                                            style="max-width:300px; margin-top:10px; border-radius:10px; cursor:pointer;"
                                            onclick="event.stopPropagation(); window.open(this.src)">
                                        @else
                                        <p class="text-muted mt-2">Tidak ada lampiran</p>
                                        @endif

                                    </div>
                                </div>

                                <hr>

                                <strong>Status Saat Ini</strong>
                                <p>
                                    @if($ticket->status == 'done')
                                    <span class="badge bg-success">Done</span>
                                    @elseif($ticket->status == 'process')
                                    <span class="badge bg-primary">Process</span>
                                    @elseif($ticket->status == 'pending')
                                    <span class="badge bg-warning text-dark">Pending</span>
                                    @else
                                    <span class="badge bg-secondary">Cancel</span>
                                    @endif
                                </p>

                                <div class="d-flex gap-2">

                                    @if($ticket->status == 'pending')
                                    <form method="POST" action="{{ route('tickets.take',$ticket->id) }}">
                                        @csrf
                                        <button class="btn btn-primary">Ambil Ticket</button>
                                    </form>
                                    @endif

                                    @if($ticket->status == 'process')
                                    <form method="POST" action="{{ route('tickets.done',$ticket->id) }}">
                                        @csrf
                                        <button class="btn btn-success">Selesai</button>
                                    </form>
                                    @endif

                                </div>

                            </div>
                        </td>
                    </tr>

                    @endforeach

                </tbody>
            </table>
        </div>

        {{ $tickets->links() }}

    </div>

</div>

<script>
    function toggleDetail(id) {
        const row = document.getElementById(id);
        row.style.display = (row.style.display === "none") ? "table-row" : "none";
    }
</script>

@endsection