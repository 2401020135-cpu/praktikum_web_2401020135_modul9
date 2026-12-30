<!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8"><title>Daftar Dokumen</title></head>
<body><h1>Daftar Dokumen</h1>
<p>Masuk sebagai {{ auth()->user()->name }} ({{ auth()->user()->role }})</p>
<form method="POST" action="{{ route('logout') }}">@csrf
<button type="submit">Keluar</button></form>
<form method="GET" action="{{ route('dokumen.index') }}">
<p>Cari judul <input name="cari" value="{{ $cari }}"></p>
<p>Kategori <select name="kategori_id"><option value="">Semua</option>
@foreach ($kategoris as $kategori)
<option value="{{ $kategori->id }}" @selected((string)$kategoriId === (string)$kategori->id)>{{ $kategori->nama }}</option>
@endforeach
</select></p><button type="submit">Terapkan</button></form>
@can('kelola-dokumen') <p><a href="{{ route('dokumen.create') }}">Tambah Dokumen</a></p> @endcan
@if (session('status')) <p>{{ session('status') }}</p> @endif
@foreach ($errors->all() as $pesan) <p>{{ $pesan }}</p> @endforeach
<table border="1"><tr><th>Nomor</th><th>Judul</th><th>Kategori</th>
@can('kelola-dokumen') <th>Aksi</th> @endcan</tr>
@forelse ($dokumens as $dokumen)
<tr><td>{{ $dokumen->nomor }}</td><td>{{ $dokumen->judul }}</td>
<td>{{ $dokumen->kategori->nama }}</td>
@can('kelola-dokumen') <td><a href="{{ route('dokumen.edit',$dokumen) }}">Ubah</a>
<form method="POST" action="{{ route('dokumen.destroy',$dokumen) }}">
@csrf @method('DELETE') <button type="submit">Hapus</button>
</form></td> @endcan</tr>
@empty
<tr><td colspan="{{ auth()->user()->can('kelola-dokumen') ? 4 : 3 }}">Dokumen tidak ditemukan.</td></tr>
@endforelse
</table></body></html>
