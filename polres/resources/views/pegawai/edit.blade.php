@extends('template_side')

@section('title', 'Edit Pegawai')

@section('content')
<div class="container">
    <h3>Edit Pegawai</h3>
    <form action="{{ route('pegawai.update', $pegawai->id_pegawai) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label>User</label>
           <div class="form-group">
                <label for="id_user">ID User</label>
                 <input type="number" name="id_user" class="form-control"
                    value="{{ old('id_user', $pegawai->id_user) }}" required>
            </div>
        </div>
        <div class="form-group">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" value="{{ $pegawai->nama }}" required>
        </div>
        <div class="form-group">
            <label>Jabatan</label>
            <input type="text" name="jabatan" class="form-control" value="{{ $pegawai->jabatan }}">
        </div>
        <div class="form-group">
            <label>Alamat</label>
            <textarea name="alamat" class="form-control">{{ $pegawai->alamat }}</textarea>
        </div>
        <button class="btn btn-success">Update</button>
        <a href="{{ route('pegawai.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
