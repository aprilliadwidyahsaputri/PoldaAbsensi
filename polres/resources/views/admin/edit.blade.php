@extends('template_side')

@section('title', 'Edit Admin')

@section('content')
<div class="container">
    <h3>Edit Admin</h3>

    <form action="{{ route('admin.manage.update', $admin->id_pegawai) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group mb-3">
            <label for="nama">Nama</label>
            <input type="text" name="nama" class="form-control" value="{{ $admin->nama }}" required>
        </div>


        <div class="form-group mb-3">
            <label for="jabatan">Jabatan</label>
            <input type="text" name="jabatan" class="form-control" value="{{ $admin->jabatan }}">
        </div>

        <div class="form-group mb-3">
            <label for="alamat">Alamat</label>
            <textarea name="alamat" class="form-control">{{ $admin->alamat }}</textarea>
        </div>

        <div class="form-group">
            <label>TTL</label>
            <input type="date" name="ttl" value="{{ $admin->ttl }}" class="form-control">
        </div>

        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" value="{{ $admin->user->username }}" class="form-control">
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('admin.manage.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
