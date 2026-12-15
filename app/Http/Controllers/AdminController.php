<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function admin()
    {
        $jumlahBarang = Barang::count();
        $barangMasuk = 0;
        $barangKeluar = 0;
        $jumlahPegawai = User::count();

        return view('admin.beranda', compact(
            'jumlahBarang',
            'barangMasuk',
            'barangKeluar',
            'jumlahPegawai'
        ));
    }

    public function barang()
    {
        $data = Barang::paginate(2);
        return view('admin.barang.index', compact('data'));
    }

    public function tambah_barang()
    {
        return view('admin.barang.tambah');
    }

    public function edit_barang($id)
    {
        $data = Barang::find($id);
        return view('admin.barang.edit', compact('data'));
    }

    public function simpan_barang(Request $req)
    {
        Barang::create($req->all());
        notify()->success('Berhasil Disimpan');
        return redirect('/admin/barang');
    }

    public function update_barang(Request $req, $id)
    {
        Barang::find($id)->update($req->all());
        notify()->success('Berhasil Diupdate');
        return redirect('/admin/barang');
    }

    public function delete_barang($id)
    {
        Barang::find($id)->delete();
        emotify('success', 'Berhasil Di Hapus');
        return back();
    }
}   