
@extends('layouts.admin')

@section('title', 'Serah Terima')

@section('page-title', 'Serah Terima Barang')

@section('content')

    <div class="panel">

        <h2>Barang Temuan Siap Diambil</h2>

        <p style="color:#78809b;font-size:12px;margin-top:-8px">
            Hanya laporan temuan yang telah disetujui dan belum memiliki catatan serah terima.
        </p>

        <div class="table-wrap">

            <table>
                <thead>
                    <tr>
                        <th>Kode / Barang</th>
                        <th>Kategori</th>
                        <th>Lokasi</th>
                        <th>Pelapor / Kontak</th>
                        <th>Form Serah Terima</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($reports as $r)
                        <tr>
                            <td>
                                <b>{{ $r->code }}</b>
                                <br>
                                {{ $r->item_name }}
                            </td>

                            <td>{{ $r->category?->name }}</td>

                            <td>{{ $r->location }}</td>

                            <td>
                                {{ $r->reporter_name }}
                                <br>
                                {{ $r->reporter_phone }}
                            </td>

                            <td style="min-width:260px">
                                <form method="POST" action="{{ route('admin.handovers.store',$r) }}">
                                    @csrf

                                    <input
                                        name="recipient_name"
                                        placeholder="Nama penerima"
                                        required
                                        style="margin-bottom:5px"
                                    >

                                    <input
                                        name="recipient_identity"
                                        placeholder="Nomor KTM / KTP"
                                        required
                                        style="margin-bottom:5px"
                                    >

                                    <input
                                        type="date"
                                        name="handover_date"
                                        value="{{ date('Y-m-d') }}"
                                        required
                                        style="margin-bottom:5px"
                                    >

                                    <input
                                        name="officer_name"
                                        value="{{ session('admin_name') }}"
                                        placeholder="Nama petugas"
                                        required
                                        style="margin-bottom:5px"
                                    >

                                    <textarea
                                        name="notes"
                                        placeholder="Catatan (opsional)"
                                        style="min-height:55px;margin-bottom:5px"
                                    ></textarea>

                                    <button
                                        class="btn success"
                                        title="Catat bahwa barang ini sudah diserahkan kepada pemiliknya"
                                    >
                                        Simpan Serah Terima
                                    </button>
                                </form>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="5" class="empty">
                                Belum ada barang temuan yang siap diserahterimakan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>

    </div>

    <div class="panel">

        <h2>Riwayat Serah Terima</h2>

        <div class="table-wrap">

            <table>
                <thead>
                    <tr>
                        <th>Kode Laporan</th>
                        <th>Barang</th>
                        <th>Penerima</th>
                        <th>Identitas</th>
                        <th>Tanggal</th>
                        <th>Petugas</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($handovers as $h)
                        <tr>
                            <td>{{ $h->report?->code }}</td>
                            <td>{{ $h->report?->item_name }}</td>
                            <td>{{ $h->recipient_name }}</td>
                            <td>{{ $h->recipient_identity }}</td>
                            <td>{{ $h->handover_date?->format('d/m/Y') }}</td>
                            <td>{{ $h->officer_name }}</td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="6" class="empty">
                                Belum ada riwayat serah terima.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>

        <div class="pagination">
            {{ $handovers->links() }}
        </div>

    </div>

@endsection
