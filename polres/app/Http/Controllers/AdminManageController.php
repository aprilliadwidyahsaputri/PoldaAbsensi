<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminManageController extends Controller
{
    public function index()
    {
        $admins = Pegawai::where(DB::raw('LOWER(jabatan)'), 'admin')->get();
        return view('admin.index', compact('admins'));
    }

    public function create()
    {
        return view('admin.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'   => 'required|string|max:255',
            'username'   => 'required|string|max:255',
            'password'   => 'required',
            'jabatan'   => 'required|string|max:255',
            'alamat' => 'nullable|string|max:255',
            'ttl'    => 'nullable|date',
        ]);

        $user = User::create([
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role' => 'admin'
        ]);

        Pegawai::create([
            'id_user' => $user->id,
            'nama' => $request->nama,
            'alamat' => $request->alamat,
            'jabatan' => $request->jabatan,
            'ttl' => $request->ttl,
        ]);

        return redirect()->route('admin.manage.index')->with('success', 'Admin berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $admin = Pegawai::findOrFail($id);
        return view('admin.edit', compact('admin'));
    }

    public function update(Request $request, $id)
    {
        $admin = Pegawai::findOrFail($id);

        $request->validate([
            'nama'    => 'required|string|max:255',
            'alamat'  => 'nullable|string|max:255',
            'jabatan' => 'required|string|max:255',
            'ttl'     => 'nullable|date',
        ]);

        $admin->update([
            'nama'    => $request->nama,
            'alamat'  => $request->alamat,
            'jabatan' => $request->jabatan,
            'ttl'     => $request->ttl,
        ]);

        $admin->user->username = $request->username;

        if (!empty($request->password)) {
            $admin->user->password = Hash::make($request->password);
        }

        $admin->user->save();

        return redirect()->route('admin.manage.index')->with('success', 'Admin berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $admin = Pegawai::findOrFail($id);
        $admin->delete();

        return redirect()->route('admin.manage.index')->with('success', 'Admin berhasil dihapus.');
    }
}
