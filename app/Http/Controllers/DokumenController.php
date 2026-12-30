<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BukuController extends Controller
{
    public function index(Request $request): View
    {
        $filter = $request->validate([
            'cari'        => ['nullable', 'string', 'max:100'],
            'kategori_id' => ['nullable', 'integer', 'exists:kategoris,id'],
        ]);
 
        $cari       = trim((string) ($filter['cari'] ?? ''));
        $kategoriId = $filter['kategori_id'] ?? null;
        $kategoris  = Kategori::orderBy('nama')->get();
            
        $bukus = Buku::with('kategori')
                ->when($cari !== '', fn ($q) =>
        $q->where('judul', 'like', '%' . $cari . '%'))
                ->when($kategoriId, fn ($q, $id) =>
        $q->where('kategori_id', $id))
                ->orderBy('kode')->get();
            
        return view('buku.index', compact(
            'bukus', 'kategoris', 'cari', 'kategoriId'
        ));
    }


    // CREATE: tampilkan form kosong
    public function create(): View
    {
        return view('buku.form', [
            'buku'      => new Buku(),
            'kategoris' => Kategori::orderBy('nama')->get(),
        ]);
    }

    // CREATE: simpan data setelah validasi
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'kode'        => ['required', 'max:10', 'unique:bukus,kode'],
            'judul'       => ['required', 'max:255'],
            'kategori_id' => ['required', 'exists:kategoris,id'],
        ]);

        Buku::create($data);

        return redirect()->route('buku.index')->with('status', 'Buku ditambahkan.');
    }

    // UPDATE: tampilkan form berisi data lama (route model binding)
    public function edit(Buku $buku): View
    {
        return view('buku.form', [
            'buku'      => $buku,
            'kategoris' => Kategori::orderBy('nama')->get(),
        ]);
    }

    // UPDATE: ignore id sendiri agar kode tidak dianggap duplikat dengan dirinya
    public function update(Request $request, Buku $buku): RedirectResponse
    {
        $data = $request->validate([
            'kode'        => ['required', 'max:10', Rule::unique('bukus', 'kode')->ignore($buku->id)],
            'judul'       => ['required', 'max:255'],
            'kategori_id' => ['required', 'exists:kategoris,id'],
        ]);

        $buku->update($data);

        return redirect()->route('buku.index')->with('status', 'Buku diperbarui.');
    }

    // DELETE
    public function destroy(Buku $buku): RedirectResponse
    {
        $buku->delete();

        return redirect()->route('buku.index')->with('status', 'Buku dihapus.');
    }
}