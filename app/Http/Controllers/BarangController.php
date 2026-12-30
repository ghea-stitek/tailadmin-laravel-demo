<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        //mengambil nilai parameter 'search' dari request dan menghapus spasi di awal dan akhir string
        $search = $request->string('search')->trim();

        //mengambil data barang dari database dengan menggunakan model Barang, kemudian melakukan filter berdasarkan nilai parameter 'search' jika ada, mengurutkan data berdasarkan waktu terbaru, dan membatasi jumlah data yang ditampilkan per halaman menjadi 5
        $barangs = Barang::query()
            ->when($search->isNotEmpty(), function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('kode', 'like', "%{$search}%")
                        ->orWhere('nama', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(5)
            ->withQueryString();
        //menampilkan view 'pages.barang.index' sekaligus mempassing data variable $barangs 
        return view('pages.barang.index', compact('barangs'));
    }

    public function store(Request $request)
    {
        //validasi input data dari request, memastikan bahwa kode, nama, dan stok sesuai dengan aturan yang ditentukan
        $validated = $request->validate([
            'kode' => ['required', 'string', 'max:50', 'unique:barangs,kode'],
            'nama' => ['required', 'string', 'max:255'],
            'stok' => ['required', 'integer', 'min:0'],
        ]);

        //menyimpan data barang baru ke dalam database menggunakan model Barang
        Barang::create($validated);

        return redirect()
            ->route('barang.index') //jika berhasil menyimpan data, maka akan diarahkan ke halaman route('barang.index') dan menampilkan pesan sukses
            ->with('success', 'Data barang berhasil ditambahkan.');
    }

    public function update(Request $request, Barang $barang)
    {
        $validated = $request->validate([
            'kode' => ['required', 'string', 'max:50', Rule::unique('barangs', 'kode')->ignore($barang->id)],
            'nama' => ['required', 'string', 'max:255'],
            'stok' => ['required', 'integer', 'min:0'],
        ]);

        $barang->update($validated);

        return redirect()
            ->route('barang.index')
            ->with('success', 'Data barang berhasil diperbarui.');
    }

    public function destroy(Barang $barang)
    {
        $barang->delete();

        return redirect()
            ->route('barang.index')
            ->with('success', 'Data barang berhasil dihapus.');
    }
}
