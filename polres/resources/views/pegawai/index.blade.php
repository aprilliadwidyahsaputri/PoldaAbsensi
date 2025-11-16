@extends('template_side')

@section('title', 'Data Pegawai')

@section('content')
<div class="container">
    <h3>Data Pegawai</h3>
    <a href="{{ route('pegawai.create') }}" class="btn btn-primary mb-3">+ Tambah Pegawai</a>
    <!-- Import Excel -->
<form action="{{ route('pegawai.import.excel') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <input type="file" name="file" required>
    <button type="submit" class="btn btn-success">Import Excel</button>
</form>

<!-- Export -->
<a href="{{ route('pegawai.export.excel') }}" class="btn btn-primary">Export Excel</a>
<a href="{{ route('pegawai.export.pdf') }}" class="btn btn-danger">Export PDF</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Jabatan</th>
                <th>Alamat</th>
                <th>Username</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pegawai as $p)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $p->nama }}</td>
                    <td>{{ $p->jabatan ?? '-' }}</td>
                    <td>{{ $p->alamat ?? '-' }}</td>
                    <td>{{ $p->user->username ?? '-' }}</td>
                    <td>
                        <a href="{{ route('pegawai.edit', $p->id_pegawai) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('pegawai.destroy', $p->id_pegawai) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Yakin hapus data ini?')" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center">Belum ada data pegawai.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
