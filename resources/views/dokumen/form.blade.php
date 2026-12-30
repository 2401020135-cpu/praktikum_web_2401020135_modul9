<!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8"><title>Form Dokumen</title></head>
<body><h1>{{ $dokumen->exists ? 'Ubah Dokumen' : 'Tambah Dokumen' }}</h1>
<form method="POST" action="{{ $dokumen->exists ? route('dokumen.update',$dokumen) : route('dokumen.store') }}">
@csrf
@if ($dokumen->exists) @method('PUT') @endif
<p>Nomor <input name="nomor" value="{{ old('nomor',$dokumen->nomor) }}"></p>
<p>Judul <input name="judul" value="{{ old('judul',$dokumen->judul) }}"></p>
<p>Kategori <select name="kategori_id">
@foreach ($kategoris as $kategori)
<option value="{{ $kategori->id }}" @selected(old('kategori_id',$dokumen->kategori_id)==$kategori->id)>{{ $kategori->nama }}</option>
@endforeach
</select></p>
@foreach ($errors->all() as $pesan) <p>{{ $pesan }}</p> @endforeach
<button type="submit">Simpan</button></form>
<p><a href="{{ route('dokumen.index') }}">Kembali</a></p></body></html>