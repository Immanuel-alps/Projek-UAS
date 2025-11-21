@extends('layouts.app')

@section('title', 'Dashboard Admin - Beasiswa Sawit')

@section('content')

    @include('partials._hero', ['userRole' => 'Admin'])

    <div class="container mt-4">
        <div class="row g-4">

            {{-- Menggunakan partial _card untuk setiap item --}}

            @include('partials._card', [
                'icon' => 'fa-users',
                'title' => 'Data Mahasiswa',
                'description' => 'Kelola daftar mahasiswa penerima beasiswa.',
                'link' => route('mahasiswas.index')
            ])

            @include('partials._card', [
                'icon' => 'fa-graduation-cap',
                'title' => 'Data Beasiswa',
                'description' => 'Informasi program dan jadwal beasiswa kelapa sawit.',
                'link' => route('beasiswa.index')
            ])

            @include('partials._card', [
                'icon' => 'fa-flask',
                'title' => 'Data Penelitian',
                'description' => 'Akses data dan topik penelitian terkait sawit.',
                'link' => route('penelitian.index')
            ])

            @include('partials._card', [
                'icon' => 'fa-trophy',
                'title' => 'Data Lomba',
                'description' => 'Informasi kompetisi dan lomba akademik kelapa sawit.',
                'link' => route('lomba.index') 
            ])

            @include('partials._card', [
                'icon' => 'fa-briefcase',
                'title' => 'Data Magang',
                'description' => 'Temukan peluang magang di industri sawit.',
                'link' => route('magang.index')
            ])

            @include('partials._card', [
                'icon' => 'fa-building',
                'title' => 'Lowongan Kerja',
                'description' => 'Lihat karir terbaru di perusahaan mitra.',
                'link' => route('lowongan.index')
            ])

            @include('partials._card', [
                'icon' => 'fa-handshake',
                'title' => 'Info Kolaborasi',
                'description' => 'Peluang kolaborasi proyek dan riset.',
                'link' => route('kolaborasi.index')
            ])

            @include('partials._card', [
                'icon' => 'fa-user-circle',
                'title' => 'Profil Anda',
                'description' => 'Lihat dan ubah informasi pribadi Anda.',
                'link' => '#'
            ])

        </div>
    </div>

@endsection
