
@extends('layouts.admin')

@section('title', 'Kategori')

@section('page-title', 'Manajemen Kategori')

@section('content')

    <div class="panel">

        <div class="toolbar">

            <form class="toolbar" method="GET">
                <input
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari kategori..."
                >

                <button class="btn">Cari</button>

                <a
                    class="btn light"
                    href="{{ route('admin.categories.index') }}"
                    title="Hapus pencarian dan tampilkan semua kategori"
                >
                    Reset
                </a>
            </form>

            <a
                class="btn"
                style="margin-left:auto"
                href="{{ route('admin.categories.create') }}"
            >
                + Tambah Kategori
            </a>

        </div>

        <div class="table-wrap">

            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th>Jumlah Laporan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($categories as $category)
                        <tr>
                            <td>{{ $categories->firstItem()+$loop->index }}</td>

                            <td>
                                <b>{{ $category->name }}</b>
                            </td>

                            <td>{{ $category->description ?: '—' }}</td>

                            <td>{{ $category->reports_count }}</td>

                            <td>
                                <div class="actions">

                                    <a
                                        class="btn light"
                                        href="{{ route('admin.categories.edit',$category) }}"
                                        title="Ubah nama atau deskripsi kategori ini"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        method="POST"
                                        action="{{ route('admin.categories.destroy',$category) }}"
                                        onsubmit="return confirm('Hapus kategori ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            class="btn danger"
                                            title="Hapus kategori ini (hanya bisa jika belum dipakai laporan)"
                                        >
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="5" class="empty">
                                Belum ada kategori.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>

        <div class="pagination">
            {{ $categories->links() }}
        </div>

    </div>

@endsection
