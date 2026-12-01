
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">

    <title>@yield('title','Admin') · Lost&Found</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy:#07145f;
            --blue:#3546e2;
            --pale:#eaf2ff;
            --ink:#182044;
            --muted:#78809b;
            --line:#e4e8f2;
            --bg:#f6f8fc;
            --green:#0b946b;
            --orange:#df762e;
            --red:#c43b4b
        }

        * {
            box-sizing: border-box
        }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--ink);
            font-family: Poppins,Arial,sans-serif;
            font-size: 14px
        }

        .admin-shell {
            min-height: 100vh;
            display: flex
        }

        .sidebar {
            width: 255px;
            flex-shrink: 0;
            background: var(--navy);
            color: #fff;
            padding: 26px 17px;
            display: flex;
            flex-direction: column
        }

        .brand {
            font-size: 25px;
            font-weight: 800;
            letter-spacing: -1px;
            padding: 0 12px 5px
        }

        .brand-sub {
            font-size: 11px;
            color: #bdc8ff;
            padding: 0 12px 25px
        }

        .admin-label {
            border-top: 1px solid #ffffff25;
            padding: 20px 12px 12px;
            color: #c9d2ff;
            font-size: 12px
        }

        .nav {
            display: grid;
            gap: 6px
        }

        .nav a {
            padding: 12px 13px;
            border-radius: 11px;
            color: #e8ebff;
            text-decoration: none;
            font-weight: 500
        }

        .nav a:hover,.nav a.active {
            background: #3546e2;
            color: white
        }

        .logout {
            margin-top: auto;
            padding-top: 25px
        }

        .logout button {
            width: 100%;
            border: 0;
            border-radius: 10px;
            background: #d83d4c;
            color: #fff;
            padding: 12px;
            font: 600 13px Poppins;
            cursor: pointer
        }

        .main {
            flex: 1;
            min-width: 0;
            padding: 30px clamp(16px,3vw,42px)
        }

        .topline {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            margin-bottom: 24px
        }

        .page-title {
            font-size: 25px;
            color: var(--navy);
            font-weight: 800;
            margin: 0
        }

        .welcome {
            font-size: 12px;
            color: var(--muted)
        }

        .panel {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 16px;
            padding: 22px;
            box-shadow: 0 5px 18px #10245b08;
            margin-bottom: 20px
        }

        .panel h2 {
            margin: 0 0 17px;
            color: var(--navy);
            font-size: 17px
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4,minmax(0,1fr));
            gap: 15px;
            margin-bottom: 20px
        }

        .stat {
            background: white;
            border: 1px solid var(--line);
            border-left: 4px solid var(--blue);
            border-radius: 14px;
            padding: 19px
        }

        .stat strong {
            display: block;
            font-size: 29px;
            color: var(--navy)
        }

        .stat span {
            color: var(--muted);
            font-size: 12px
        }

        .toolbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            margin-bottom: 17px
        }

        .field {
            display: grid;
            gap: 6px;
            margin-bottom: 14px
        }

        .field label {
            font-size: 12px;
            font-weight: 600;
            color: var(--navy)
        }

        input,select,textarea {
            width: 100%;
            border: 1px solid #d9deeb;
            border-radius: 9px;
            padding: 10px 12px;
            font: 13px Poppins;
            color: var(--ink);
            background: #fff;
            min-height: 42px
        }

        textarea {
            min-height: 100px;
            resize: vertical
        }

        input:focus,select:focus,textarea:focus {
            outline: 0;
            border-color: var(--blue);
            box-shadow: 0 0 0 3px #3546e21a
        }

        .toolbar input,.toolbar select {
            width: auto;
            min-width: 160px
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            border: 0;
            border-radius: 9px;
            background: var(--navy);
            color: #fff;
            text-decoration: none;
            padding: 10px 15px;
            font: 600 12px Poppins;
            cursor: pointer
        }

        .btn:hover {
            background: var(--blue)
        }

        .btn.light {
            background: var(--pale);
            color: var(--navy)
        }

        .btn.danger {
            background: #fff0f1;
            color: var(--red)
        }

        .btn.success {
            background: #e5f7f0;
            color: var(--green)
        }

        .table-wrap {
            overflow-x: auto
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 700px
        }

        th,td {
            text-align: left;
            padding: 12px 10px;
            border-bottom: 1px solid var(--line);
            vertical-align: middle
        }

        th {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .04em;
            color: var(--muted);
            background: #fafbfe
        }

        td {
            font-size: 12px
        }

        .badge {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            background: #eef1f8;
            color: #5d6680;
            font-size: 10px;
            font-weight: 600
        }

        .badge.pending {
            background: #fff3df;
            color: #a96912
        }

        .badge.verified {
            background: #e8efff;
            color: #3346c7
        }

        .badge.returned {
            background: #e4f7ef;
            color: #087b59
        }

        .badge.rejected {
            background: #ffebed;
            color: #b52e40
        }

        .alert {
            padding: 12px 15px;
            border-radius: 10px;
            margin-bottom: 16px;
            font-size: 12px
        }

        .alert.success {
            background: #e8f8f0;
            color: #087b59
        }

        .alert.error {
            background: #fff0f1;
            color: #b52e40
        }

        .error-text {
            color: #b52e40;
            font-size: 11px
        }

        .actions {
            display: flex;
            gap: 6px;
            flex-wrap: wrap
        }

        .pagination {
            padding-top: 15px
        }

        .pagination nav {
            display: flex;
            justify-content: space-between
        }

        .pagination a,.pagination span {
            padding: 6px 10px;
            color: var(--navy)
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2,minmax(0,1fr));
            gap: 0 16px
        }

        .full {
            grid-column: 1/-1
        }

        .empty {
            text-align: center;
            color: var(--muted);
            padding: 30px
        }

        .photo-thumb {
            width: 52px;
            height: 42px;
            object-fit: cover;
            border-radius: 7px
        }

        @media(max-width:900px) {
            .sidebar {
                width: 210px
            }

            .stats {
                grid-template-columns: repeat(2,1fr)
            }
        }

        @media(max-width:640px) {
            .admin-shell {
                display: block
            }

            .sidebar {
                width: 100%;
                padding: 17px
            }

            .brand {
                font-size: 22px
            }

            .brand-sub {
                padding-bottom: 12px
            }

            .admin-label {
                padding: 10px 12px
            }

            .nav {
                grid-template-columns: repeat(2,minmax(0,1fr))
            }

            .nav a {
                font-size: 11px;
                padding: 10px
            }

            .logout {
                padding-top: 12px
            }

            .main {
                padding: 22px 14px
            }

            .topline {
                align-items: flex-start;
                flex-direction: column
            }

            .stats {
                gap: 9px
            }

            .stat {
                padding: 14px
            }

            .stat strong {
                font-size: 23px
            }

            .panel {
                padding: 15px
            }

            .form-grid {
                grid-template-columns: 1fr
            }

            .full {
                grid-column: auto
            }
        }

        /* ---- Efek hover sederhana ---- */

        .btn,.logout button,.nav a,input,select,textarea,.stat {
            transition: background .2s,color .2s,border-color .2s,transform .2s,box-shadow .2s
        }

        .btn:hover {
            transform: translateY(-1px)
        }

        .btn.light:hover {
            background: var(--blue);
            color: #fff
        }

        .btn.danger:hover {
            background: var(--red);
            color: #fff
        }

        .btn.success:hover {
            background: var(--green);
            color: #fff
        }

        .logout button:hover {
            background: #b8283a;
            transform: translateY(-1px)
        }

        input:hover,select:hover,textarea:hover {
            border-color: var(--blue)
        }

        tbody tr {
            transition: background .15s
        }

        tbody tr:hover td {
            background: #eef3ff
        }

        tbody tr:hover td:first-child {
            box-shadow: inset 3px 0 0 var(--blue)
        }

        .stat:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 18px #10245b14
        }

        /* ---- Warna kartu statistik ---- */

        .stat.blue {
            border-left-color: #3546e2;
            background: #eef1ff
        }

        .stat.blue strong {
            color: #3546e2
        }

        .stat.green {
            border-left-color: #0b946b;
            background: #e8f8f1
        }

        .stat.green strong {
            color: #0b946b
        }

        .stat.orange {
            border-left-color: #df762e;
            background: #fff3e8
        }

        .stat.orange strong {
            color: #df762e
        }

        .stat.red {
            border-left-color: #c43b4b;
            background: #fff0f1
        }

        .stat.red strong {
            color: #c43b4b
        }

        .stat.purple {
            border-left-color: #7a4fd6;
            background: #f2edff
        }

        .stat.purple strong {
            color: #7a4fd6
        }

        .stats.five {
            grid-template-columns: repeat(5,minmax(0,1fr))
        }

        @media(max-width:900px) {
            .stats.five {
                grid-template-columns: repeat(2,1fr)
            }
        }

        /* ---- Label filter tanggal (Rekapitulasi) ---- */

        .toolbar.align-end {
            align-items: flex-end
        }

        .filter-field {
            display: grid;
            gap: 4px;
            font-size: 11px;
            font-weight: 600;
            color: var(--navy)
        }
    </style>
</head>

<body>

    <div class="admin-shell">

        <aside class="sidebar">

            <div class="brand">Lost&Found</div>

            <div class="brand-sub">
                Sistem Informasi Kehilangan & Temuan
            </div>

            <div class="admin-label">
                MENU ADMINISTRATOR
            </div>

            <nav class="nav">

                <a
                    class="{{ request()->routeIs('admin.dashboard')?'active':'' }}"
                    href="{{ route('admin.dashboard') }}"
                >
                    ▦ &nbsp; Dashboard
                </a>

                <a
                    class="{{ request()->routeIs('admin.categories.*')?'active':'' }}"
                    href="{{ route('admin.categories.index') }}"
                >
                    ▤ &nbsp; Manajemen Kategori
                </a>

                <a
                    class="{{ request()->routeIs('admin.reports.*')?'active':'' }}"
                    href="{{ route('admin.reports.index') }}"
                >
                    ▣ &nbsp; Manajemen Laporan
                </a>

                <a
                    class="{{ request()->routeIs('admin.verification.*')?'active':'' }}"
                    href="{{ route('admin.verification.index') }}"
                >
                    ✓ &nbsp; Verifikasi Laporan
                </a>

                <a
                    class="{{ request()->routeIs('admin.handovers.*')?'active':'' }}"
                    href="{{ route('admin.handovers.index') }}"
                >
                    ⇄ &nbsp; Serah Terima
                </a>

                <a
                    class="{{ request()->routeIs('admin.recap.*')?'active':'' }}"
                    href="{{ route('admin.recap.index') }}"
                >
                    ▥ &nbsp; Rekapitulasi
                </a>

            </nav>

            <form class="logout" action="{{ route('admin.logout') }}" method="POST">
                @csrf

                <button
                    type="submit"
                    title="Keluar dari halaman admin dan kembali ke beranda"
                >
                    Keluar
                </button>
            </form>

        </aside>

        <main class="main">

            <div class="topline">

                <h1 class="page-title">
                    @yield('page-title', 'Dashboard')
                </h1>

                <div class="welcome">
                    Halo, {{ session('admin_name','Administrator') }}
                </div>

            </div>

            @if(session('success'))
                <div class="alert success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert error">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert error">
                    {{ $errors->first() }}
                </div>
            @endif

            @yield('content')

        </main>

    </div>

</body>
</html>
