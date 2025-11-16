@extends('template_side')

@section('title', 'Tambah Pegawai')

@section('content')
<div class="container">
    <h3>Tambah Pegawai</h3>

    <form action="{{ route('pegawai.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="id_pegawai" class="form-label">ID Pegawai</label>
            <input type="text" name="id_pegawai" id="id_pegawai" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="nama" class="form-label">Nama</label>
            <input type="text" name="nama" id="nama" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="jabatan" class="form-label">Jabatan</label>
            <input type="text" name="jabatan" id="jabatan" class="form-control">
        </div>

        <div class="mb-3">
            <label for="alamat" class="form-label">Alamat</label>
            <textarea name="alamat" id="alamat" class="form-control"></textarea>
        </div>

        <div class="mb-3">
            <label for="id_user" class="form-label">ID User (opsional)</label>
            <input type="number" name="id_user" id="id_user" class="form-control" placeholder="Isi jika user sudah terdaftar">
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('pegawai.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
