@extends('layouts.main')

@section('title', 'index | Rizky Dharma Setia')

@section('content')
 

<main class="main-content">
    <section class="home-section">
        <div class="home-text">
            <p class="subtitle">WELCOME TO MY PERSONAL WEBSITE</p>
            <h1>Hello, I'm <span>Rizky Dharma Setia</span></h1>
            <h3>Informatics Student & Technology Enthusiast</h3>

            <p>
                Welcome to my personal portfolio website! I'm an Informatics student
                at Universitas Paramadina who is passionate about technology,
                programming, and digital innovation.
            </p>

            <p>
                I enjoy exploring new things, developing creative ideas, and
                turning what I learn into real projects. For me, technology is
                not just about writing code, but also about creating solutions
                that can make everyday life easier.
            </p>

            <div class="home-buttons">
               <a href="{{ route('about') }}" class="btn btn-info">More About Me</a>
               <a href="{{ route('portfolio') }}" class="btn btn-outline-light">View My Work</a>
            </div>
        </div>

        <div class="home-info">
            <div class="info-box">
                <i class="fas fa-code"></i>
                <h5>Programming</h5>
                <p>Learning and building projects through code.</p>
            </div>

            <div class="info-box">
                <i class="fas fa-laptop-code"></i>
                <h5>Web Development</h5>
                <p>Creating websites with HTML, CSS, and Bootstrap.</p>
            </div>

            <div class="info-box">
                <i class="fas fa-lightbulb"></i>
                <h5>Creative Learning</h5>
                <p>Exploring ideas and developing new skills.</p>
            </div>
        </div>
    </section>

    <footer>
        <p>© 2026 Rizky Dharma Setia. All Rights Reserved.</p>
    </footer>
</main>
@endsection
