
@extends('layouts.app')

@section('title', 'Home - My Internship Journey')

@section('content')

<header class="site-header">
    <nav class="navbar" id="mainNavbar">

        <span class="nav-indicator"></span>

        <a href="#home" class="nav-link active">Home</a>
        <a href="#about" class="nav-link">Tentang Saya</a>
        <a href="#company" class="nav-link">Perusahaan</a>
        <a href="#project" class="nav-link">Proyek</a>
        <a href="#documentation" class="nav-link">Dokumentasi</a>
        <a href="#closing" class="nav-link">Penutup</a>

    </nav>
</header>

<main>

    <section id="home" class="home-section">

        <div class="home-content">

           <div class="home-text">

    <p class="home-label">
        LAPORAN PRAKTIK KERJA LAPANGAN
    </p>

    <h1>Perjalanan Praktik Kerja Lapangan.</h1>

    <div class="home-line"></div>

    <p class="home-description">
        Pengalaman dan hal baru yang saya pelajari
        selama menjalani Praktik Kerja Lapangan.
    </p>

    <div class="home-divider"></div>

    <div class="student-info">
        <p class="student-name">Grace Imanuel Subagio</p>
        <p>NIS: 7420</p>
        <p>XI Rekayasa Perangkat Lunak 1</p>
    </div>

</div>

            <div class="home-logo">
                <img src="{{ asset('images/logo.png') }}"
                     alt="Logo Sekolah">
            </div>

        </div>

    </section>

@include('pages.about')
@include('pages.company')
@include('pages.project')
@include('pages.dokumentasi')
@include('pages.penutup')

</main>

@endsection
