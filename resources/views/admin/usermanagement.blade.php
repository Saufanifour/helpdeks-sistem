@extends('layouts.app')

@section('title','User Management')

@section('content')

<div class="container-fluid">

    <div class="glass-card">

        <h4 class="text-primary mb-3">User Management</h4>

        {{-- SUCCESS --}}
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- ERROR --}}
        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        {{-- VALIDATION ERROR --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- FORM TAMBAH USER -->
        <div class="card mb-4">
            <div class="card-body">
                <h5>Buat Admin / Staff</h5>

                <form action="{{ route('users.store') }}" method="POST">
                    @csrf

                    <div class="row">

                        <div class="col-md-3 mb-2">
                            <input type="text" name="name" class="form-control" placeholder="Nama" required>
                        </div>

                        <div class="col-md-3 mb-2">
                            <input type="email" name="email" class="form-control" placeholder="Email" required>
                        </div>

                        <div class="col-md-3 mb-2">
                            <input type="password" name="password" class="form-control" placeholder="Password" required>
                        </div>

                        <div class="col-md-3 mb-2">
                            <select name="role" class="form-select" required>
                                <option value="">Pilih Role</option>
                                <option value="admin">Admin</option>
                                <option value="staff">Staff</option>
                            </select>
                        </div>

                        <!-- DEPARTMENT -->
                        <div class="col-md-6 mb-2">
                            <select name="department_id" class="form-select" required>
                                <option value="">Pilih Department</option>
                                @foreach($departments as $department)
                                    <option value="{{ $department->id }}">
                                        {{ $department->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- DIVISION -->
                        <div class="col-md-6 mb-2">
                            <select name="division_id" class="form-select" required>
                                <option value="">Pilih Division</option>
                                @foreach($divisions as $division)
                                    <option value="{{ $division->id }}">
                                        {{ $division->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-12 mt-2">
                            <button class="btn btn-success w-100">
                                Tambah User
                            </button>
                        </div>

                    </div>
                </form>
            </div>
        </div>

        <!-- TABLE USER -->
        <div class="table-responsive">
            <table class="table table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Department</th>
                        <th>Division</th>
                        <th width="320">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                @forelse($users as $user)

                    <tr>

                        <td>{{ $user->name }}</td>

                        <td>{{ $user->email }}</td>

                        <td>
                            <span class="badge bg-primary">
                                {{ strtoupper($user->role) }}
                            </span>
                        </td>

                        <td>{{ $user->department->name ?? '-' }}</td>

                        <td>{{ $user->division->name ?? '-' }}</td>

                        <td>

                            @if($user->role != 'admin')

                            <div class="d-flex gap-2">

                                <!-- RESET PASSWORD -->
                                <form method="POST" action="{{ route('users.reset',$user->id) }}" class="d-flex gap-1">
                                    @csrf

                                    <input
                                        type="password"
                                        name="new_password"
                                        class="form-control form-control-sm"
                                        placeholder="Password baru"
                                        required
                                    >

                                    <button class="btn btn-warning btn-sm">
                                        Reset
                                    </button>
                                </form>

                                <!-- DELETE USER -->
                                <form method="POST" action="{{ route('users.destroy',$user->id) }}">
                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-danger btn-sm">
                                        Hapus
                                    </button>
                                </form>

                            </div>

                            @else

                                <span class="badge bg-secondary">
                                    Protected
                                </span>

                            @endif

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="6" class="text-center">
                            Tidak ada user
                        </td>
                    </tr>

                @endforelse

                </tbody>

            </table>
        </div>

        <div class="mt-3">
            {{ $users->withQueryString()->links() }}
        </div>

    </div>

</div>

@endsection