@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
    <h1>Profil Pengguna</h1>

    <table style="max-width: 500px;">
        <tr>
            <th style="width: 160px;">Nama</th>
            <td>{{ $user->name }}</td>
        </tr>
        <tr>
            <th>Email</th>
            <td>{{ $user->email }}</td>
        </tr>
        <tr>
            <th>Role</th>
            <td>{{ ucfirst($user->role) }}</td>
        </tr>
    </table>

    <h2 style="margin-top: 28px;">Ganti Password</h2>

    <form action="{{ route('profile.password') }}" method="POST" style="max-width: 400px;">
        @csrf
        @method('PUT')

        <div style="margin-top: 12px;">
            <label for="current_password" style="display: block; font-weight: bold;">Password Lama</label>
            <input type="password" name="current_password" id="current_password" style="width: 100%; padding: 6px; margin-top: 4px; box-sizing: border-box;">
            @error('current_password')
                <div style="color: #b91c1c; font-size: 14px; margin-top: 4px;">{{ $message }}</div>
            @enderror
        </div>

        <div style="margin-top: 12px;">
            <label for="password" style="display: block; font-weight: bold;">Password Baru</label>
            <input type="password" name="password" id="password" style="width: 100%; padding: 6px; margin-top: 4px; box-sizing: border-box;">
            @error('password')
                <div style="color: #b91c1c; font-size: 14px; margin-top: 4px;">{{ $message }}</div>
            @enderror
        </div>

        <div style="margin-top: 12px;">
            <label for="password_confirmation" style="display: block; font-weight: bold;">Konfirmasi Password Baru</label>
            <input type="password" name="password_confirmation" id="password_confirmation" style="width: 100%; padding: 6px; margin-top: 4px; box-sizing: border-box;">
        </div>

        <button type="submit" class="btn" style="margin-top: 16px;">Simpan Password Baru</button>
    </form>
@endsection