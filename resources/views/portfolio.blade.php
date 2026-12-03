@extends('layouts.main')

@section('title', 'Portfolio | Rizky Dharma Setia')

@section('content')
<main class="main-content">
    
    <section class="content-section">
        <p class="subtitle">SOME OF MY WORK</p>
        <h1 class="section-title">My <span>Portfolio</span></h1>

        <p class="section-description">
            Here are some of the projects I have worked on during my learning
            journey. Each project gave me an opportunity to practice my skills,
            explore new technologies, and understand how ideas can be turned
            into working applications.
        </p>

        <div class="row g-4 mt-3">
            @foreach($projects as $project)
                <div class="col-md-6">
                    <div class="project-card">
                        <img src="{{ asset('assets/' . $project->image) }}" alt="{{ $project->title }}">
                        <div class="project-content">
                            <h3>{{ $project->title }}</h3>
                            <p>{{ $project->description }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="about-card mt-5">
            <h3>More Projects Coming Soon!</h3>
            <p>
                My portfolio is continuously growing as I learn and experiment
                with new technologies. I look forward to creating more projects,
                improving my development skills, and exploring new challenges
                in the world of Informatics.
            </p>
        </div>
    </section>

    <footer>
        <p>© 2026 Rizky Dharma Setia. All Rights Reserved.</p>
    </footer>
</main>
@endsection