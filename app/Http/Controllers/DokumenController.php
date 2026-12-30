<?php

namespace App\Http\Controllers;

use App\Models\Dokumen;
use App\Models\Kategori;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DokumenController extends Controller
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
            
        $dokumens = Dokumen::with('kategori')
                ->when($cari !== '', fn ($q) =>
        $q->where('judul', 'like', '%' . $cari . '%'))
                ->when($kategoriId, fn ($q, $id) =>
        $q->where('kategori_id', $id))
                ->orderBy('nomor')->get();
            
        return view('dokumen.index', compact(
            'dokumens', 'kategoris', 'cari', 'kategoriId'
        ));
    }


    public function create(): View
    {
        return view('dokumen.form', [
            'dokumen'      => new Dokumen(),
            'kategoris' => Kategori::orderBy('nama')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nomor'        => ['required', 'max:10', 'unique:dokumens,nomor'],
            'judul'       => ['required', 'max:255'],
            'kategori_id' => ['required', 'exists:kategoris,id'],
        ]);

        Dokumen::create($data);

        return redirect()->route('dokumen.index')->with('status', 'Dokumen ditambahkan.');
    }

    public function edit(Dokumen $dokumen): View
    {
        return view('dokumen.form', [
            'dokumen'      => $dokumen,
            'kategoris' => Kategori::orderBy('nama')->get(),
        ]);
    }

    public function update(Request $request, Dokumen $dokumen): RedirectResponse
    {
        $data = $request->validate([
            'nomor'        => ['required', 'max:10', Rule::unique('dokumens', 'nomor')->ignore($dokumen->id)],
            'judul'       => ['required', 'max:255'],
            'kategori_id' => ['required', 'exists:kategoris,id'],
        ]);

        $dokumen->update($data);

        return redirect()->route('dokumen.index')->with('status', 'Dokumen diperbarui.');
    }

    // DELETE
    public function destroy(Dokumen $dokumen): RedirectResponse
    {
        $dokumen->delete();

        return redirect()->route('dokumen.index')->with('status', 'Dokumen dihapus.');
    }
}