@extends('layouts.app')

@section('title', 'Skills')

@section('content')

<div class="container">

    <div class="page-title">
        <h1>My Skills</h1>
        <p>Teknologi yang sedang saya pelajari dan kembangkan.</p>
    </div>

    <div class="skills-grid">

        @foreach ($skills as $skill)

        <div class="card skill-card">
            <div class="skill-icon">💻</div>

            <h2>{{ $skill }}</h2>

            <p>
                Saya sedang mempelajari dan mengembangkan
                kemampuan dalam {{ $skill }}.
            </p>
        </div>

        @endforeach

    </div>

</div>

@endsection