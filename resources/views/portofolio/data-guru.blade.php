@extends('layouts.app')
@section('title', 'Data guru')
@section('content')
<section class="page-guru">
    <div class="guru-heading">
        <div>
            <h1>Data guru</h1>
            <p>Kelola informasi guru yang tersimpan di database.</p>
        </div>
        <a class="btn btn-dark" href="{{ route('data_guru.create') }}">Tambah guru</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success guru-alert" role="status">{{ session('success') }}</div>
    @endif
    @if (session('warning'))
        <div class="alert alert-warning guru-alert" role="status">{{ session('warning') }}</div>
    @endif

    <div class="guru-grid">
        @foreach ($gurus as $guru)
            <div class="guru-card">
                <img class="avatar" src="{{ $guru->foto && $guru->foto !== 'guru-logo.svg' ? Storage::disk('public')->url($guru->foto) : asset('images/guru-logo.svg') }}" alt="Foto {{ $guru->nama_guru }}">
                <a class="guru-edit" href="{{ route('data_guru.edit', $guru) }}">Edit</a>
                <div class="info">
                    <p class="nama">{{ $guru->nama_guru }}</p>
                    <p class="nip">NIP: {{ $guru->nip }}</p>
                    <p class="mapel">{{ $guru->mapel?->nama_mapel ?? 'Mata pelajaran belum ditentukan' }}</p>
                </div>
            </div>
        @endforeach

        @if ($gurus->isEmpty())
            <div class="guru-empty">
                <p>Belum ada data guru.</p>
                <a class="btn btn-outline-dark" href="{{ route('data_guru.create') }}">Tambah data guru pertama</a>
            </div>
        @endif
    </div>
</section>
@endsection
