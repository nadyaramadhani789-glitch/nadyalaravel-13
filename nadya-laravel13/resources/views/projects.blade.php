@extends('layouts.app')

@section('title', 'Projects')

@section('content')

<div class="container">

    <div class="page-title">
        <h1>My Projects</h1>
        <p>Beberapa project yang sedang saya kerjakan.</p>
    </div>

    <div class="projects-grid">

        <div class="card project-card">
            <div class="project-icon">🌐</div>
            <h2>Website Portfolio</h2>
            <p>
                Website portfolio pribadi menggunakan
                Laravel dan Blade.
            </p>
            <span class="project-tag">Laravel</span>
        </div>

        <div class="card project-card">
            <div class="project-icon">🍔</div>
            <h2>Food Ordering</h2>
            <p>
                Project sederhana untuk membuat sistem
                pemesanan makanan.
            </p>
            <span class="project-tag">PHP</span>
        </div>

        <div class="card project-card">
            <div class="project-icon">📒</div>
            <h2>perpustakaan web</h2>
            <p>
               informasi buku buku melalui website sekolah(perpustakaan)
            </p>
            <span class="project-tag">HTML & CSS</span>
        </div>

    </div>

</div>

@endsection