@extends('template_side')

@section('title', 'Tambah Admin')

@section('content')
<div class="container">
    <h3>Tambah Admin</h3>
    <form action="{{ route('admin.manage.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Alamat</label>
            <input type="text" name="alamat" class="form-control">
        </div>
        <div class="form-group">
            <label>TTL</label>
            <input type="date" name="ttl" class="form-control">
        </div>
        <div class="form-group">
            <label>Jabatan</label>
            <input type="text" name="jabatan" class="form-control">
        </div>
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" class="form-control">
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" class="form-control">
        </div>


        <button type="submit" class="btn btn-success">Simpan</button>
    </form>
</div>
@endsection
