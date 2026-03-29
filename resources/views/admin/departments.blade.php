@extends('layouts.app')

@section('title','Departments')

@section('content')

<div class="container-fluid">

<div class="glass-card">

<h4 class="mb-4 text-primary">Departments</h4>

<form method="POST" action="{{ route('departments.store') }}" class="mb-4">
@csrf

<div class="row">
<div class="col-md-6">
<input type="text" name="name" class="form-control" placeholder="Nama Department" required>
</div>

<div class="col-md-3">
<button class="btn btn-primary">Tambah</button>
</div>
</div>

</form>

<table class="table table-hover">
<thead>
<tr>
<th>ID</th>
<th>Nama</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>

@foreach($departments as $dept)

<tr>
<td>{{ $dept->id }}</td>
<td>{{ $dept->name }}</td>
<td>
<a href="{{ route('departments.delete',$dept->id) }}" class="btn btn-danger btn-sm">
Hapus
</a>
</td>
</tr>

@endforeach

</tbody>

</table>

</div>

</div>

@endsection