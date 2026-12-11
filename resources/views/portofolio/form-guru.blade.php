@extends('layouts.app')
@section('title', $guru ? 'Edit guru' : 'Tambah guru')
@section('content')
<section class="page-guru-form">
    <div class="guru-form-card">
        <h1>{{ $guru ? 'Edit data guru' : 'Tambah guru' }}</h1>
        <p>Lengkapi informasi guru di bawah ini.</p>

        <form method="POST" action="{{ $guru ? route('data_guru.update', $guru) : route('data_guru.store') }}" enctype="multipart/form-data">
            @csrf
            @if ($guru)
                @method('PUT')
            @endif

            <div class="mb-3">
                <label class="form-label" for="nama_guru">Nama guru</label>
                <input class="form-control @error('nama_guru') is-invalid @enderror" id="nama_guru" name="nama_guru" type="text" value="{{ old('nama_guru', $guru?->nama_guru) }}" maxlength="30" required>
                @error('nama_guru')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label" for="nip">NIP</label>
                <input class="form-control @error('nip') is-invalid @enderror" id="nip" name="nip" type="text" value="{{ old('nip', $guru?->nip) }}" maxlength="18" required>
                @error('nip')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label" for="mapel">Mata pelajaran</label>
                <input class="form-control @error('mapel') is-invalid @enderror" id="mapel" name="mapel" type="text" list="daftar-mapel" value="{{ old('mapel', $guru?->mapel?->nama_mapel) }}" maxlength="100" required>
                <datalist id="daftar-mapel">
                    @foreach ($mapels as $mapel)
                        <option value="{{ $mapel->nama_mapel }}">
                    @endforeach
                </datalist>
                <div class="form-text">Mata pelajaran baru akan ditambahkan ke database.</div>
                @error('mapel')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label" for="foto">{{ $guru ? 'Ganti foto guru (opsional)' : 'Foto guru' }}</label>
                @if ($guru)
                    <div class="mb-2">
                        <img class="guru-photo-preview" src="{{ $guru->foto && $guru->foto !== 'guru-logo.svg' ? Storage::disk('public')->url($guru->foto) : asset('images/guru-logo.svg') }}" alt="Foto {{ $guru->nama_guru }}">
                    </div>
                @endif
                <input class="form-control @error('foto') is-invalid @enderror" id="foto" name="foto" type="file" accept=".jpg,.jpeg,.png,.webp" @required(!$guru)>
                <div class="form-text">Format JPG, PNG, atau WEBP. Maksimal 2 MB.</div>
                @error('foto')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="guru-form-actions">
                <a class="btn btn-outline-secondary" href="{{ route('data_guru') }}">Kembali</a>
                <div class="guru-form-submit-actions">
                    @if ($guru)
                        <button class="btn btn-outline-danger" type="submit" form="delete-guru-form">Hapus guru</button>
                    @endif
                    <button class="btn btn-dark" type="submit">{{ $guru ? 'Simpan perubahan' : 'Simpan guru' }}</button>
                </div>
            </div>
        </form>
        @if ($guru)
            <form id="delete-guru-form" method="POST" action="{{ route('data_guru.destroy', $guru) }}" onsubmit="return confirm('Yakin ingin menghapus data guru ini? Tindakan ini tidak dapat dibatalkan.')">
                @csrf
                @method('DELETE')
            </form>
        @endif
    </div>
</section>
@endsection
