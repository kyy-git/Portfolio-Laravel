@extends('layouts.main')

@section('title', 'about | Rizky Dharma Setia')

@section('content')
 
<main class="main-content">
    <section class="content-section">
        <p class="subtitle">GET TO KNOW ME BETTER</p>
        <h1 class="section-title">About <span>Me</span></h1>

        <div class="about-card">
            <h3>Who Am I?</h3>
            <p>
                Hello! My name is Rizky Dharma Setia. I am an Informatics student
                at Universitas Paramadina with a strong interest in technology
                and digital development. I am currently learning how technology
                works and how it can be used to solve problems in everyday life.
            </p>

            <p>
                My learning journey has introduced me to several areas of
                Informatics, including programming, website development,
                databases, and the Internet of Things (IoT). I enjoy experimenting
                with new ideas, building small projects, and understanding how
                different technologies work together.
            </p>

            <p>
                I believe that becoming a good developer takes more than just
                technical knowledge. It also requires curiosity, creativity,
                consistency, and the willingness to keep learning from mistakes.
                That is why I always try to improve my skills through coursework,
                personal projects, and new experiences.
            </p>
        </div>

        <div class="row g-4 mt-3">
            <div class="col-md-6">
                <div class="about-card h-100">
                    <h4><i class="fas fa-graduation-cap"></i> Education</h4>
                    <h5>Universitas Paramadina</h5>
                    <p>Undergraduate Student — Informatics Engineering</p>
                    <small>2025 - Present</small>
                </div>
            </div>

            <div class="col-md-6">
                <div class="about-card h-100">
                    <h4><i class="fas fa-laptop-code"></i> What I Explore</h4>
                    <p>
                        Web Development, Programming, Database Management,
                        Internet of Things, and Software Development.
                    </p>
                </div>
            </div>
        </div>

        <div class="about-card mt-4">
            <h3>Beyond Technology</h3>
            <p>
                Outside my academic activities, I enjoy listening to music,
                singing, playing volleyball and basketball, and spending time
                enjoying nature. These activities help me stay motivated,
                explore different perspectives, and maintain a balance between
                learning and personal interests.
            </p>
        </div>
    </section>

    <footer>
        <p>© 2026 Rizky Dharma Setia. All Rights Reserved.</p>
    </footer>
</main>
@endsection
