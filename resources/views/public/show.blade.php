
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">

    <title>Detail Barang · Lost&Found</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box
        }

        body {
            margin: 0;
            background: #f5f7fc;
            font: 14px Poppins;
            color: #172044
        }

        .nav {
            background: #07145f;
            padding: 18px 6%;
            color: white
        }

        .nav a {
            color: white;
            text-decoration: none;
            font-weight: 700
        }

        .box {
            max-width: 800px;
            margin: 40px auto;
            background: white;
            border-radius: 18px;
            padding: 28px;
            box-shadow: 0 8px 25px #0b1a4810
        }

        .photo {
            width: 100%;
            max-height: 360px;
            object-fit: contain;
            background: #edf2fc;
            border-radius: 12px
        }

        .tag {
            color: #3042ba;
            background: #eaf0ff;
            padding: 6px 12px;
            border-radius: 30px;
            font-size: 11px
        }

        .details {
            line-height: 2;
            color: #5f6882
        }

        .btn {
            display: inline-block;
            margin-top: 18px;
            padding: 12px 18px;
            border-radius: 25px;
            background: #07145f;
            color: white;
            text-decoration: none;
            font-weight: 600;
            font-size: 12px
        }

        @media(max-width:600px) {
            .box {
                margin: 20px;
                padding: 18px
            }
        }
    </style>
</head>

<body>

    <header class="nav">
        <a href="{{ route('home') }}">Lost&Found · Kembali</a>
    </header>

    <main class="box">

        @if($report->photo)
            <img
                class="photo"
                src="{{ asset('storage/'.$report->photo) }}"
                alt="Foto barang"
            >
        @else
            <div
                class="photo"
                style="height:180px;display:grid;place-items:center;color:#78809b"
            >
                Foto belum tersedia
            </div>
        @endif

        <br>
        <br>

        <span class="tag">{{ $report->category?->name }}</span>

        <h1 style="color:#07145f">{{ $report->item_name }}</h1>

        <div class="details">
            <b>Kode laporan:</b> {{ $report->code }}
            <br>

            <b>Lokasi ditemukan:</b> {{ $report->location }}
            <br>

            <b>Tanggal ditemukan:</b> {{ $report->event_date?->format('d M Y') }}
            <br>

            <b>Deskripsi:</b> {{ $report->description }}
        </div>

        <hr style="border:0;border-top:1px solid #e6eaf2;margin:20px 0">

        <h3 style="color:#07145f">Prosedur Pengambilan Barang</h3>

        <p class="details">
            Silakan datang ke pos layanan Lost&amp;Found dengan membawa KTM/KTP dan menyebutkan kode laporan serta ciri-ciri spesifik barang untuk proses verifikasi kepemilikan.
        </p>

        <a class="btn" href="{{ route('home') }}">
            Kembali ke Daftar Barang
        </a>

    </main>

</body>
</html>
