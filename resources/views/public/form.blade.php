
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">

    <title>Lapor {{ $type==='lost'?'Kehilangan':'Temuan' }} · Lost&Found</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box
        }

        body {
            margin: 0;
            background: #f5f7fc;
            color: #172044;
            font: 14px Poppins,Arial
        }

        .nav {
            background: #07145f;
            padding: 17px max(5%,calc((100% - 900px)/2));
            display: flex;
            justify-content: space-between;
            align-items: center
        }

        .nav a {
            color: #fff;
            text-decoration: none;
            font-weight: 700
        }

        .logo {
            font-size: 24px
        }

        .container {
            max-width: 900px;
            margin: 35px auto;
            padding: 0 18px
        }

        .panel {
            background: #fff;
            border-radius: 18px;
            padding: 30px;
            box-shadow: 0 8px 25px #0b1a4810
        }

        .title {
            background: linear-gradient(100deg,#07145f,#3546e2);
            color: #fff;
            border-radius: 12px;
            padding: 17px 20px;
            margin-bottom: 10px
        }

        .title h1 {
            font-size: 20px;
            margin: 0
        }

        .note {
            color: #7c849c;
            font-size: 12px;
            margin: 0 0 25px
        }

        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0 18px
        }

        .field {
            margin-bottom: 17px
        }

        .field label {
            display: block;
            font-weight: 600;
            color: #07145f;
            font-size: 12px;
            margin-bottom: 7px
        }

        input,select,textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #dce1ed;
            border-radius: 9px;
            font: 13px Poppins
        }

        textarea {
            min-height: 105px
        }

        .full {
            grid-column: 1/-1
        }

        .actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 8px
        }

        .btn {
            border: 0;
            border-radius: 25px;
            background: #07145f;
            color: white;
            padding: 12px 22px;
            font: 600 12px Poppins;
            text-decoration: none;
            cursor: pointer
        }

        .btn.alt {
            background: #edf1fb;
            color: #07145f
        }

        .error {
            color: #be3344;
            font-size: 11px;
            margin-top: 4px
        }

        .hint {
            color: #78809b;
            font-size: 11px
        }

        @media(max-width:600px) {
            .panel {
                padding: 19px
            }

            .grid {
                grid-template-columns: 1fr
            }

            .full {
                grid-column: auto
            }

            .actions {
                flex-direction: column-reverse
            }

            .btn {
                text-align: center
            }
        }

        .btn,.nav a {
            transition: background .2s,color .2s,transform .2s
        }

        .btn:hover {
            background: #3546e2;
            transform: translateY(-1px)
        }

        .btn.alt:hover {
            background: #3546e2;
            color: #fff
        }

        .nav a:hover {
            color: #bdc8ff
        }
    </style>
</head>

<body>

    <header class="nav">
        <a class="logo" href="{{ route('home') }}">Lost&Found</a>

        <a href="{{ route('home') }}" title="Kembali ke halaman beranda tanpa mengirim laporan">
            ← Kembali ke Beranda
        </a>
    </header>

    <main class="container">
        <div class="panel">

            <div class="title">
                <h1>Formulir Laporan {{ $type==='lost'?'Kehilangan':'Temuan' }}</h1>
            </div>

            <p class="note">
                {{ $type==='lost'?'Isi informasi barang yang hilang. Laporan akan diperiksa admin.':'Terima kasih telah membantu. Barang temuan akan ditampilkan setelah diverifikasi admin.' }}
            </p>

            <form method="POST" action="{{ route('reports.store',$type) }}" enctype="multipart/form-data">
                @csrf

                <div class="grid">

                    <div class="field">
                        <label>{{ $type==='lost'?'Nama Pelapor':'Nama Penemu' }} *</label>
                        <input
                            name="reporter_name"
                            value="{{ old('reporter_name') }}"
                            required
                            maxlength="120"
                            placeholder="Nama lengkap"
                        >
                        @error('reporter_name')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field">
                        <label>Kontak *</label>
                        <input
                            name="reporter_phone"
                            value="{{ old('reporter_phone') }}"
                            required
                            maxlength="40"
                            placeholder="08xx-xxxx-xxxx"
                        >
                        @error('reporter_phone')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field">
                        <label>Kategori Barang *</label>
                        <select name="category_id" required>
                            <option value="">Pilih kategori...</option>

                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('category_id')==$category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('category_id')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field">
                        <label>Nama Barang *</label>
                        <input
                            name="item_name"
                            value="{{ old('item_name') }}"
                            required
                            maxlength="120"
                            placeholder="Contoh: Dompet kulit hitam"
                        >
                        @error('item_name')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field">
                        <label>Deskripsi Barang *</label>
                        <textarea
                            name="description"
                            required
                            maxlength="2000"
                            placeholder="Jelaskan ciri-ciri barang secara detail"
                        >{{ old('description') }}</textarea>

                        @error('description')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field">
                        <label>Lokasi {{ $type==='lost'?'Kehilangan':'Ditemukan' }} *</label>
                        <input
                            name="location"
                            value="{{ old('location') }}"
                            required
                            maxlength="180"
                            placeholder="Gedung / ruangan"
                        >
                        @error('location')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    @if($type==='found')
                        <div class="field">
                            <label>Petugas Penerima *</label>
                            <select name="receiver_staff" required>
                                <option value="">Pilih petugas...</option>

                                @foreach(['Satpam Pos Gerbang Utama','Petugas Layanan Kemahasiswaan','Admin Lost&Found'] as $staff)
                                    <option @selected(old('receiver_staff')===$staff)>
                                        {{ $staff }}
                                    </option>
                                @endforeach
                            </select>

                            @error('receiver_staff')
                                <div class="error">{{ $message }}</div>
                            @enderror
                        </div>
                    @endif

                    <div class="field">
                        <label>Tanggal {{ $type==='lost'?'Kehilangan':'Ditemukan' }} *</label>
                        <input
                            type="date"
                            name="event_date"
                            value="{{ old('event_date') }}"
                            max="{{ date('Y-m-d') }}"
                            required
                        >
                        @error('event_date')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="field">
                        <label>Lampiran Foto (Opsional)</label>
                        <input
                            type="file"
                            name="photo"
                            accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                        >

                        <div class="hint">Format JPG/PNG, maksimal 3 MB.</div>

                        @error('photo')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <div class="actions">
                    <a
                        class="btn alt"
                        href="{{ route('home') }}"
                        title="Batalkan pengisian dan kembali ke beranda"
                    >
                        Batal
                    </a>

                    <button
                        class="btn"
                        type="submit"
                        title="Kirim laporan untuk diperiksa admin"
                    >
                        Kirim Laporan
                    </button>
                </div>

            </form>
        </div>
    </main>

</body>
</html>
