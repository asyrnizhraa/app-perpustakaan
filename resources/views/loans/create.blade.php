@extends('layouts.app')

@section('title', 'Tambah Peminjaman')

@section('content')
    <div style="max-width: 640px; margin: 0 auto;">
        <h1>Tambah Transaksi Peminjaman</h1>
        <p><a href="{{ route('loans.index') }}" style="color: #2563eb; text-decoration: none;">&larr; Kembali ke daftar peminjaman</a></p>

        <form action="{{ route('loans.store') }}" method="POST">
            @csrf

            <div style="margin-top: 14px;">
                <label for="member_id" style="display: block; font-weight: 600; margin-bottom: 6px;">Anggota Peminjam</label>
                <select name="member_id" id="member_id">
                    <option value="">-- Pilih Anggota --</option>
                    @foreach ($members as $member)
                        <option value="{{ $member->id }}" @selected(old('member_id') == $member->id)>
                            {{ $member->nama }} ({{ $member->nim }})
                        </option>
                    @endforeach
                </select>
                @error('member_id')
                    <div style="color: #b91c1c; font-size: 13px; margin-top: 4px;">{{ $message }}</div>
                @enderror
            </div>

            <div style="background: #f8fafc; border: 1px solid #e2e8f0; padding: 10px 14px; border-radius: 8px; margin-top: 14px; font-size: 13.5px; color: #475569;">
                Petugas pencatat: <strong>{{ auth()->user()->name }}</strong> (otomatis dari sesi login)
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-top: 14px;">
                <div>
                    <label for="tanggal_pinjam" style="display: block; font-weight: 600; margin-bottom: 6px;">Tanggal Pinjam</label>
                    <input type="date" name="tanggal_pinjam" id="tanggal_pinjam" value="{{ old('tanggal_pinjam', date('Y-m-d')) }}">
                    @error('tanggal_pinjam')
                        <div style="color: #b91c1c; font-size: 13px; margin-top: 4px;">{{ $message }}</div>
                    @enderror
                </div>

                <div>
                    <label for="tanggal_kembali" style="display: block; font-weight: 600; margin-bottom: 6px;">Tanggal Kembali</label>
                    <input type="date" name="tanggal_kembali" id="tanggal_kembali" value="{{ old('tanggal_kembali', date('Y-m-d', strtotime('+7 days'))) }}">
                    @error('tanggal_kembali')
                        <div style="color: #b91c1c; font-size: 13px; margin-top: 4px;">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div style="margin-top: 18px;">
                <label for="book-search" style="display: block; font-weight: 600; margin-bottom: 6px;">Pilih Buku yang Dipinjam</label>
                <input type="text" id="book-search" placeholder="🔍 Ketik judul buku, penulis, atau kode rak (misal: Lt. 1 A-1)..." style="margin-bottom: 8px;">

                <div id="book-list" style="border: 1px solid #cbd5e1; border-radius: 8px; padding: 8px; max-height: 240px; overflow-y: auto; background: #fff;">
                    @forelse ($books as $book)
                        @php
                            $kodeRak = $book->kode_rak ?? ($book->category?->lokasi_rak ? $book->category->lokasi_rak . '-1' : '-');
                        @endphp
                        <label class="book-item" data-search="{{ strtolower($book->judul . ' ' . $book->penulis . ' ' . $kodeRak) }}"
                            style="display: flex; align-items: center; justify-content: space-between; padding: 8px 10px; border-bottom: 1px solid #f1f5f9; cursor: pointer; font-weight: 400; margin: 0;">
                            <span style="display: flex; align-items: center; gap: 10px;">
                                <input type="checkbox" name="book_ids[]" value="{{ $book->id }}"
                                    @checked(in_array($book->id, old('book_ids', [])))
                                    style="width: auto; margin: 0;">
                                <span>
                                    <strong style="color: #0f172a;">{{ $book->judul }}</strong>
                                    <small style="display: block; color: #64748b;">{{ $book->penulis }} &bull; <strong>{{ $kodeRak }}</strong></small>
                                </span>
                            </span>
                            <span class="badge {{ $book->stok > 0 ? 'badge-dikembalikan' : 'badge-terlambat' }}">
                                Stok: {{ $book->stok }}
                            </span>
                        </label>
                    @empty
                        <p style="padding: 10px; color: #64748b; margin: 0;">Belum ada data buku.</p>
                    @endforelse
                    <p id="book-empty-msg" style="display: none; padding: 12px; text-align: center; color: #64748b; margin: 0;">
                        Buku tidak ditemukan.
                    </p>
                </div>
                @error('book_ids')
                    <div style="color: #b91c1c; font-size: 13px; margin-top: 4px;">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn" style="margin-top: 22px; width: 100%; padding: 11px;">Simpan Transaksi Peminjaman</button>
        </form>
    </div>

    <script>
        document.getElementById('book-search').addEventListener('input', function () {
            const keyword = this.value.toLowerCase().trim();
            const items = document.querySelectorAll('#book-list .book-item');
            let visibleCount = 0;

            items.forEach(item => {
                const text = item.getAttribute('data-search');
                const match = text.includes(keyword);
                item.style.display = match ? 'flex' : 'none';
                if (match) visibleCount++;
            });

            document.getElementById('book-empty-msg').style.display = visibleCount === 0 ? 'block' : 'none';
        });
    </script>
@endsection