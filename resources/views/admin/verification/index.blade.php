
@extends('layouts.admin')

@section('title', 'Verifikasi')

@section('page-title', 'Verifikasi Laporan')

@section('content')

    <div class="panel">

        <h2>Antrean Menunggu Verifikasi</h2>

        <p style="color:#78809b;font-size:12px;margin-top:-8px">
            Periksa kecocokan informasi sebelum menyetujui atau menolak laporan.
        </p>

        <div class="table-wrap">

            <table>
                <thead>
                    <tr>
                        <th>Kode / Tanggal</th>
                        <th>Jenis & Barang</th>
                        <th>Pelapor</th>
                        <th>Kategori</th>
                        <th>Lokasi</th>
                        <th>Detail Verifikasi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($reports as $r)
                        <tr>
                            <td>
                                <b>{{ $r->code }}</b>
                                <br>
                                {{ $r->event_date?->format('d/m/Y') }}
                            </td>

                            <td>
                                {{ $r->type==='lost'?'Kehilangan':'Temuan' }}
                                <br>
                                <b>{{ $r->item_name }}</b>
                            </td>

                            <td>
                                {{ $r->reporter_name }}
                                <br>
                                {{ $r->reporter_phone }}
                            </td>

                            <td>{{ $r->category?->name }}</td>

                            <td>
                                {{ $r->location }}

                                @if($r->receiver_staff)
                                    <br>
                                    <small>Petugas: {{ $r->receiver_staff }}</small>
                                @endif
                            </td>

                            <td style="min-width:240px">

                                @if($r->photo)
                                    <a href="{{ asset('storage/'.$r->photo) }}" target="_blank">
                                        Lihat foto
                                    </a>
                                    <br>
                                @endif

                                <div style="margin:6px 0">
                                    {{ $r->description }}
                                </div>

                                <form
                                    method="POST"
                                    action="{{ route('admin.verification.approve',$r) }}"
                                    style="margin-bottom:7px"
                                >
                                    @csrf

                                    <input
                                        name="admin_note"
                                        placeholder="Catatan (opsional)"
                                        style="margin-bottom:5px"
                                    >

                                    <button
                                        class="btn success"
                                        title="Setujui laporan ini (barang temuan yang disetujui akan tampil di beranda publik)"
                                    >
                                        Setujui
                                    </button>
                                </form>

                                <form
                                    method="POST"
                                    action="{{ route('admin.verification.reject',$r) }}"
                                >
                                    @csrf

                                    <input
                                        name="admin_note"
                                        placeholder="Alasan penolakan (wajib)"
                                        required
                                        style="margin-bottom:5px"
                                    >

                                    <button
                                        class="btn danger"
                                        title="Tolak laporan ini (alasan penolakan wajib diisi)"
                                    >
                                        Tolak Laporan
                                    </button>
                                </form>

                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="6" class="empty">
                                Tidak ada laporan yang menunggu verifikasi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>

        <div class="pagination">
            {{ $reports->links() }}
        </div>

    </div>

@endsection
