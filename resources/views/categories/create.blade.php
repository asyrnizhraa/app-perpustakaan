@extends('layouts.app')

@section('title', 'Tambah Kategori')

@section('content')
    <div style="max-width: 520px;">
        <h1>Tambah Kategori Buku</h1>
        <p><a href="{{ route('categories.index') }}" style="color: #2563eb; text-decoration: none;">&larr; Kembali ke daftar kategori</a></p>

        <form action="{{ route('categories.store') }}" method="POST">
            @csrf

            <div style="margin-top: 14px;">
                <label for="nama_kategori" style="display: block; font-weight: 600; margin-bottom: 6px;">Nama Kategori</label>
                <input type="text" name="nama_kategori" id="nama_kategori" value="{{ old('nama_kategori') }}" placeholder="Contoh: Teknologi" autofocus>
                @error('nama_kategori')
                    <div style="color: #b91c1c; font-size: 13px; margin-top: 4px;">{{ $message }}</div>
                @enderror
            </div>

            <div style="margin-top: 14px;">
                <label for="lokasi_rak" style="display: block; font-weight: 600; margin-bottom: 6px;">Lokasi Rak</label>
                <input type="text" name="lokasi_rak" id="lokasi_rak" value="{{ old('lokasi_rak') }}" placeholder="Contoh: Rak D - Lantai 2 (Komputer & IT)">
                @error('lokasi_rak')
                    <div style="color: #b91c1c; font-size: 13px; margin-top: 4px;">{{ $message }}</div>
                @enderror
            </div>

            <div style="margin-top: 14px;">
                <label for="deskripsi" style="display: block; font-weight: 600; margin-bottom: 6px;">Deskripsi (Opsional)</label>
                <textarea name="deskripsi" id="deskripsi" rows="3" placeholder="Keterangan singkat kategori...">{{ old('deskripsi') }}</textarea>
                @error('deskripsi')
                    <div style="color: #b91c1c; font-size: 13px; margin-top: 4px;">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn" style="margin-top: 20px;">Simpan Kategori</button>
        </form>
    </div>
@endsection