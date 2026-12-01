
@extends('layouts.admin')

@section('title', $report->exists?'Edit Laporan':'Tambah Laporan')

@section('page-title', $report->exists?'Edit Laporan':'Tambah Laporan')

@section('content')

    <div class="panel">

        <form
            method="POST"
            enctype="multipart/form-data"
            action="{{ $report->exists?route('admin.reports.update',$report):route('admin.reports.store') }}"
        >
            @csrf

            @if($report->exists)
                @method('PUT')
            @endif

            <div class="form-grid">

                @unless($report->exists)
                    <div class="field">
                        <label>Jenis Laporan *</label>

                        <select name="type" required>
                            <option value="lost" @selected(old('type',$report->type)==='lost')>
                                Kehilangan
                            </option>

                            <option value="found" @selected(old('type',$report->type)==='found')>
                                Temuan
                            </option>
                        </select>
                    </div>
                @endunless

                <div class="field">
                    <label>Nama Barang *</label>
                    <input
                        name="item_name"
                        value="{{ old('item_name',$report->item_name) }}"
                        required
                        maxlength="120"
                    >
                </div>

                <div class="field">
                    <label>Kategori *</label>

                    <select name="category_id" required>
                        <option value="">Pilih kategori</option>

                        @foreach($categories as $c)
                            <option
                                value="{{ $c->id }}"
                                @selected(old('category_id',$report->category_id)==$c->id)
                            >
                                {{ $c->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="field">
                    <label>Nama Pelapor *</label>
                    <input
                        name="reporter_name"
                        value="{{ old('reporter_name',$report->reporter_name) }}"
                        required
                    >
                </div>

                <div class="field">
                    <label>Kontak *</label>
                    <input
                        name="reporter_phone"
                        value="{{ old('reporter_phone',$report->reporter_phone) }}"
                        required
                    >
                </div>

                <div class="field">
                    <label>Lokasi *</label>
                    <input
                        name="location"
                        value="{{ old('location',$report->location) }}"
                        required
                    >
                </div>

                <div class="field">
                    <label>Tanggal Kejadian *</label>
                    <input
                        type="date"
                        name="event_date"
                        value="{{ old('event_date',$report->event_date?->format('Y-m-d')) }}"
                        required
                    >
                </div>

                <div class="field">
                    <label>Petugas Penerima (khusus temuan)</label>
                    <input
                        name="receiver_staff"
                        value="{{ old('receiver_staff',$report->receiver_staff) }}"
                    >
                </div>

                <div class="field">
                    <label>Foto (opsional)</label>
                    <input
                        type="file"
                        name="photo"
                        accept="image/jpeg,image/png"
                    >
                </div>

                <div class="field full">
                    <label>Deskripsi *</label>
                    <textarea name="description" required>{{ old('description',$report->description) }}</textarea>
                </div>

                <div class="field full">
                    <label>Catatan Admin</label>
                    <textarea name="admin_note">{{ old('admin_note',$report->admin_note) }}</textarea>
                </div>

            </div>

            <div class="actions">
                <a class="btn light" href="{{ route('admin.reports.index') }}">
                    Batal
                </a>

                <button class="btn">
                    Simpan Laporan
                </button>
            </div>

        </form>

    </div>

@endsection
