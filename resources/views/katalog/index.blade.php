<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan Canda Tawa — Kiosk Pengunjung</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --cream: #f4eee4;
            --cream-dark: #e6dccb;
            --ink: #18181b;
            --navy: #0f172a;
            --accent: #2563eb;
            --gold: #b45309;
        }
        * { box-sizing: border-box; }
        body {
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            margin: 0;
            background: #f8fafc;
            color: var(--ink);
        }
        .topbar {
            background: var(--cream);
            border-bottom: 1px solid var(--cream-dark);
            padding: 14px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }
        .topbar-brand {
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .topbar-brand img {
            height: 54px;
            border-radius: 8px;
            border: 1px solid var(--cream-dark);
        }
        .topbar-brand h1 {
            margin: 0;
            font-size: 19px;
            color: var(--ink);
        }
        .topbar-brand p {
            margin: 2px 0 0;
            font-size: 13px;
            color: #57534e;
        }
        .step-nav {
            display: flex;
            gap: 8px;
        }
        .step-btn {
            padding: 9px 16px;
            border-radius: 999px;
            font-size: 13.5px;
            font-weight: 600;
            text-decoration: none;
            border: 1px solid #cbd5e1;
            background: #fff;
            color: #334155;
            transition: all 0.2s;
        }
        .step-btn.active {
            background: var(--ink);
            color: #fff;
            border-color: var(--ink);
        }
        .container {
            max-width: 1160px;
            margin: 28px auto 48px;
            padding: 0 20px;
        }
        /* STEP 1: DENAH */
        .denah-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 6px 20px rgba(15, 23, 42, 0.05);
        }
        .floor-tabs {
            display: flex;
            gap: 10px;
            justify-content: center;
            margin-bottom: 18px;
            flex-wrap: wrap;
        }
        .floor-tab {
            padding: 10px 22px;
            border-radius: 10px;
            border: 2px solid #e2e8f0;
            background: #f8fafc;
            font-weight: 700;
            font-size: 15px;
            cursor: pointer;
            color: #334155;
        }
        .floor-tab.active {
            background: var(--cream);
            border-color: var(--ink);
            color: var(--ink);
        }
        .denah-viewer {
            text-align: center;
            background: var(--cream);
            padding: 14px;
            border-radius: 12px;
            border: 1px solid var(--cream-dark);
        }
        .denah-viewer img {
            width: 100%;
            max-width: 980px;
            border-radius: 8px;
            box-shadow: 0 4px 14px rgba(0,0,0,0.08);
        }
        .next-bar {
            margin-top: 22px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 14px;
            background: #f1f5f9;
            padding: 16px 20px;
            border-radius: 12px;
        }
        .btn-next {
            background: var(--accent);
            color: #fff;
            padding: 13px 26px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 700;
            font-size: 15px;
            display: inline-block;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
        }
        .btn-next:hover { background: #1d4ed8; }

        /* STEP 2: PENCARIAN BUKU */
        .search-hero {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            color: #fff;
            padding: 28px 24px;
            border-radius: 16px;
            margin-bottom: 22px;
        }
        .search-bar {
            display: flex;
            gap: 10px;
            background: #fff;
            padding: 8px;
            border-radius: 12px;
            margin-top: 14px;
        }
        .search-bar input {
            flex: 1;
            border: none;
            padding: 11px 14px;
            font-size: 15px;
            font-family: inherit;
            outline: none;
        }
        .search-bar button {
            background: var(--accent);
            color: #fff;
            border: none;
            padding: 11px 22px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
        }
        .filter-pills {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }
        .pill {
            background: #fff;
            color: #334155;
            text-decoration: none;
            padding: 7px 14px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 600;
            border: 1px solid #cbd5e1;
        }
        .pill.active { background: var(--ink); color: #fff; border-color: var(--ink); }
        .book-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 18px;
        }
        .book-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 18px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: 0 3px 10px rgba(15, 23, 42, 0.04);
        }
        .code-badge {
            background: var(--cream);
            border: 1.5px solid #d6c7b2;
            color: var(--ink);
            padding: 10px 14px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-weight: 700;
            font-size: 15px;
        }
        .stock-ok { background: #dcfce7; color: #166534; padding: 3px 9px; border-radius: 999px; font-size: 12px; font-weight: 600; }
        .stock-empty { background: #fee2e2; color: #991b1b; padding: 3px 9px; border-radius: 999px; font-size: 12px; font-weight: 600; }
        .pagination { margin-top: 26px; display: flex; justify-content: center; gap: 8px; flex-wrap: wrap; }
        .pagination a, .pagination span { padding: 8px 14px; background: #fff; border: 1px solid #cbd5e1; border-radius: 8px; text-decoration: none; color: #1e293b; font-size: 14px; }
        .pagination .pagination-current { background: var(--accent); color: #fff; border-color: var(--accent); font-weight: 700; }
    </style>
</head>
<body>
    <header class="topbar">
        <div class="topbar-brand">
            <img src="{{ asset('images/logo.png') }}" alt="Perpustakaan Canda Tawa">
            <div>
                <h1>Perpustakaan Canda Tawa</h1>
                <p>Panduan Denah &amp; Pencarian Kode Lokasi Buku Pengunjung</p>
            </div>
        </div>

        <div class="step-nav">
            <a href="{{ route('katalog.index', ['step' => 'denah']) }}" class="step-btn {{ $step === 'denah' ? 'active' : '' }}">
                1. Denah Ruangan
            </a>
            <a href="{{ route('katalog.index', ['step' => 'cari']) }}" class="step-btn {{ $step === 'cari' ? 'active' : '' }}">
                2. Cari Kode Buku
            </a>
        </div>
    </header>

    <div class="container">
        @if ($step === 'denah')
            {{-- TAHAP 1: DENAH LANTAI 1 & LANTAI 2 --}}
            <div class="denah-card">
                <div style="text-align: center; margin-bottom: 16px;">
                    <h2 style="margin: 0 0 6px; font-size: 22px;">Denah Lokasi Rak Buku</h2>
                    <p style="margin: 0; color: #64748b; font-size: 14px;">Pilih Lantai 1 atau Lantai 2 untuk melihat posisi rak sebelum mencari kode buku spesifik.</p>
                </div>

                <div class="floor-tabs">
                    <button type="button" class="floor-tab active" id="btn-lt1" onclick="showFloor(1)">
                        🏢 Denah Lantai 1 (Rak A – G)
                    </button>
                    <button type="button" class="floor-tab" id="btn-lt2" onclick="showFloor(2)">
                        🏢 Denah Lantai 2 (Rak A – E)
                    </button>
                </div>

                <div class="denah-viewer">
                    <img id="img-lt1" src="{{ asset('images/denah-lantai-1.png') }}" alt="Denah Lantai 1 Perpustakaan Canda Tawa">
                    <img id="img-lt2" src="{{ asset('images/denah-lantai-2.png') }}" alt="Denah Lantai 2 Perpustakaan Canda Tawa" style="display: none;">
                </div>

                <div class="next-bar">
                    <div style="font-size: 14px; color: #334155;">
                        Sudah melihat posisi rak pada denah? Lanjutkan untuk mencari <strong>Kode Rak Buku</strong> (contoh: <code>Lt. 1 A-1</code>).
                    </div>
                    <a href="{{ route('katalog.index', ['step' => 'cari']) }}" class="btn-next">
                        Lanjut ke Pencarian Kode Buku &rarr;
                    </a>
                </div>
            </div>
        @else
            {{-- TAHAP 2: PENCARIAN KODE & LOKASI BUKU --}}
            <div class="search-hero">
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
                    <div>
                        <h2 style="margin: 0; font-size: 21px;">Pencarian Kode &amp; Lokasi Rak Buku</h2>
                        <p style="margin: 4px 0 0; color: #cbd5e1; font-size: 13.5px;">Ketik judul buku, nama penulis, atau kode rak seperti <strong>Lt. 1 A-1</strong> atau <strong>Lt. 2 B-2</strong>.</p>
                    </div>
                    <a href="{{ route('katalog.index', ['step' => 'denah']) }}" style="color: #fde68a; text-decoration: none; font-size: 13.5px; font-weight: 600;">
                        &larr; Lihat Denah Lantai 1 &amp; 2
                    </a>
                </div>

                <form action="{{ route('katalog.index') }}" method="GET" class="search-bar">
                    <input type="hidden" name="step" value="cari">
                    @if (request('lantai'))
                        <input type="hidden" name="lantai" value="{{ request('lantai') }}">
                    @endif
                    @if (request('category_id'))
                        <input type="hidden" name="category_id" value="{{ request('category_id') }}">
                    @endif
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Contoh: Lt. 1 A-1, Laskar Pelangi, atau nama penulis..." autofocus>
                    <button type="submit">Cari Buku</button>
                </form>
            </div>

            {{-- Filter Lantai & Kategori --}}
            <div class="filter-pills">
                <a href="{{ route('katalog.index', array_merge(['step' => 'cari'], request()->only('q'))) }}"
                   class="pill {{ !request('lantai') && !request('category_id') ? 'active' : '' }}">
                    Semua Koleksi
                </a>
                <a href="{{ route('katalog.index', array_merge(['step' => 'cari'], request()->only('q'), ['lantai' => 'Lt. 1'])) }}"
                   class="pill {{ request('lantai') === 'Lt. 1' ? 'active' : '' }}">
                    Lantai 1
                </a>
                <a href="{{ route('katalog.index', array_merge(['step' => 'cari'], request()->only('q'), ['lantai' => 'Lt. 2'])) }}"
                   class="pill {{ request('lantai') === 'Lt. 2' ? 'active' : '' }}">
                    Lantai 2
                </a>
                @foreach ($categories as $category)
                    <a href="{{ route('katalog.index', array_merge(['step' => 'cari'], request()->only('q'), ['category_id' => $category->id])) }}"
                       class="pill {{ request('category_id') == $category->id ? 'active' : '' }}">
                        {{ $category->nama_kategori }} ({{ $category->lokasi_rak }})
                    </a>
                @endforeach
                @if (request('q') || request('lantai') || request('category_id'))
                    <a href="{{ route('katalog.index', ['step' => 'cari']) }}" class="pill" style="background: #fee2e2; color: #991b1b; border-color: #fecaca;">
                        &times; Reset Filter
                    </a>
                @endif
            </div>

            <div class="book-grid">
                @forelse ($books as $book)
                    <div class="book-card">
                        <div>
                            <div style="font-size: 11.5px; font-weight: 700; color: #2563eb; text-transform: uppercase; margin-bottom: 4px;">
                                {{ $book->category?->nama_kategori ?? 'Umum' }}
                            </div>
                            <h3 style="margin: 0 0 6px; font-size: 16.5px; color: #0f172a;">{{ $book->judul }}</h3>
                            <div style="font-size: 13px; color: #64748b; margin-bottom: 14px;">
                                Penulis: <strong>{{ $book->penulis }}</strong><br>
                                Penerbit: {{ $book->penerbit }} ({{ $book->tahun_terbit }})
                            </div>
                        </div>

                        <div>
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                                <span style="font-size: 12.5px; color: #64748b;">Ketersediaan:</span>
                                @if ($book->stok > 0)
                                    <span class="stock-ok">Tersedia ({{ $book->stok }})</span>
                                @else
                                    <span class="stock-empty">Dipinjam Habis</span>
                                @endif
                            </div>

                            <div class="code-badge">
                                <span>📍 Kode Rak</span>
                                <span style="font-size: 16px; color: #92400e;">{{ $book->kode_rak ?? ($book->category?->lokasi_rak . '-1') }}</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div style="grid-column: 1 / -1; background: #fff; padding: 36px; text-align: center; border-radius: 12px; border: 1px solid #e2e8f0;">
                        <p style="margin: 0 0 10px; color: #475569;">Buku atau kode rak yang dicari tidak ditemukan.</p>
                        <a href="{{ route('katalog.index', ['step' => 'cari']) }}" style="color: #2563eb; font-weight: 600; text-decoration: none;">Tampilkan seluruh buku</a>
                    </div>
                @endforelse
            </div>

            {{ $books->links() }}
        @endif
    </div>

    <script>
        function showFloor(floor) {
            document.getElementById('img-lt1').style.display = floor === 1 ? 'inline-block' : 'none';
            document.getElementById('img-lt2').style.display = floor === 2 ? 'inline-block' : 'none';
            document.getElementById('btn-lt1').classList.toggle('active', floor === 1);
            document.getElementById('btn-lt2').classList.toggle('active', floor === 2);
        }
    </script>
</body>
</html>