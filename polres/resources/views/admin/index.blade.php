@extends('template_side')

@section('title', 'Data Admin')

@section('content')
<div class="container">
    <h3>Data Admin</h3>
    <a href="{{ route('admin.manage.create') }}" class="btn btn-primary mb-3">+ Tambah Admin</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Alamat</th>
                <th>TTL</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($admins as $a)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $a->nama }}</td>
                <td>{{ $a->alamat ?? '-' }}</td>
                <td>{{ $a->ttl ?? '-' }}</td>
                <td>
                    <a href="{{ route('admin.manage.edit', $a->id_pegawai) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('admin.manage.destroy', $a->id_pegawai) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button onclick="return confirm('Yakin hapus?')" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
                <tr><td colspan="5" class="text-center">Belum ada admin.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
