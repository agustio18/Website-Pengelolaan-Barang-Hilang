
@extends('layouts.admin')

@section('title', $category->exists?'Edit Kategori':'Tambah Kategori')

@section('page-title', $category->exists?'Edit Kategori':'Tambah Kategori')

@section('content')

    <div class="panel">

        <form
            method="POST"
            action="{{ $category->exists?route('admin.categories.update',$category):route('admin.categories.store') }}"
        >
            @csrf

            @if($category->exists)
                @method('PUT')
            @endif

            <div class="field">
                <label>Nama Kategori *</label>
                <input
                    name="name"
                    value="{{ old('name',$category->name) }}"
                    required
                    maxlength="100"
                    placeholder="Contoh: Elektronik"
                >
            </div>

            <div class="field">
                <label>Deskripsi</label>
                <textarea
                    name="description"
                    maxlength="500"
                    placeholder="Keterangan singkat kategori"
                >{{ old('description',$category->description) }}</textarea>
            </div>

            <div class="actions">
                <a class="btn light" href="{{ route('admin.categories.index') }}">
                    Batal
                </a>

                <button class="btn">
                    Simpan Kategori
                </button>
            </div>

        </form>

    </div>

@endsection
