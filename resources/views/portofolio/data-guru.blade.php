@extends('layouts.app')
@section('title', 'Data guru')
@section('content')
<section class="page-guru">
    <div class="guru-grid">
        @foreach ($gurus as $guru)
            <div class="guru-card">
                <img class="avatar" src="{{ asset('images/guru-logo.svg') }}" alt="{{ $guru['nama'] }}">
                <div class="info">
                    <p class="nama">{{ $guru['nama'] }}</p>
                    <p class="nip">{{ $guru['nip'] }}</p>
                    <p class="mapel">{{ $guru['mapel'] }}</p>
                </div>
            </div>
        @endforeach
    </div>
</section>
@endsection
