@extends('layouts.app')

@section('title', 'Edit Anggota')

@section('content')
    <style>
        .form-box { max-width: 500px; }
        .form-box label { display: block; margin-top: 12px; font-weight: bold; }
        .form-box input, .form-box textarea, .form-box select { width: 100%; padding: 6px; margin-top: 4px; }
        .error { color: #b91c1c; font-size: 14px; margin-top: 4px; }
    </style>

    <div class="form-box">
        <h1>Edit Anggota</h1>
        <p><a href="{{ route('members.index') }}">&larr; Kembali ke daftar anggota</a></p>

        <form action="{{ route('members.update', $member['id']) }}" method="POST">
            @csrf
            @method('PUT')

            <label for="nama">Nama Lengkap</label>
            <input type="text" name="nama" id="nama" value="{{ old('nama', $member['nama']) }}">
            @error('nama')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="nim">NIM</label>
            <input type="text" name="nim" id="nim" value="{{ old('nim', $member['nim']) }}">
            @error('nim')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="email">Email</label>
            <input type="email" name="email" id="email" value="{{ old('email', $member['email']) }}">
            @error('email')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="nomor_telepon">Nomor Telepon</label>
            <input type="text" name="nomor_telepon" id="nomor_telepon" value="{{ old('nomor_telepon', $member['nomor_telepon']) }}">
            @error('nomor_telepon')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="alamat">Alamat</label>
            <textarea name="alamat" id="alamat" rows="3">{{ old('alamat', $member['alamat']) }}</textarea>
            @error('alamat')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="status">Status</label>
            <select name="status" id="status">
                <option value="aktif" @selected(old('status', $member['status']) == 'aktif')>Aktif</option>
                <option value="nonaktif" @selected(old('status', $member['status']) == 'nonaktif')>Nonaktif</option>
            </select>
            @error('status')
                <div class="error">{{ $message }}</div>
            @enderror

            <button type="submit" class="btn" style="margin-top: 20px;">Perbarui</button>
        </form>
    </div>
@endsection