@extends('layouts.main')

@section('title', 'contact | Rizky Dharma Setia')

@section('content')
 
<main class="main-content">
    <section class="content-section">
        <p class="subtitle">LET'S CONNECT</p>
        <h1 class="section-title">Contact <span>Me</span></h1>

        <p class="section-description">
            Have a question, an interesting idea, or a potential collaboration?
            Feel free to reach out! I'm always open to meeting new people,
            exchanging ideas, and learning from different experiences.
        </p>

        <div class="row g-4 mt-3">
            <div class="col-lg-5">
                <div class="contact-info">
                    <h3>Get In Touch</h3>
                    <p>
                        You can contact me through the information below.
                        Whether it's about technology, projects, or just
                        sharing ideas, I'd be happy to connect.
                    </p>

                    <div class="contact-item">
                        <i class="fas fa-envelope"></i>
                        <div>
                            <h6>Email</h6>
                            <p>rizkydharmasetia@gmail.com</p>
                        </div>
                    </div>

                    <div class="contact-item">
                        <i class="fas fa-phone"></i>
                        <div>
                            <h6>Phone</h6>
                            <p>085694747336</p>
                        </div>
                    </div>

                    <div class="contact-item">
                        <i class="fas fa-location-dot"></i>
                        <div>
                            <h6>Location</h6>
                            <p>Tangerang Selatan, Indonesia</p>
                        </div>
                    </div>

                    <div class="contact-item">
                        <i class="fab fa-github"></i>
                        <div>
                            <h6>GitHub</h6>
                            <p>github.com/kyy-git</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="contact-form">
                    <h3>Send Me a Message</h3>
                    <p>
                        Fill in the form below. I'd love to hear from you!
                    </p>

                    <form action="#" method="post">
                        <div class="mb-3">
                            <label for="name" class="form-label">Your Name</label>
                            <input type="text" class="form-control" id="name"
                                placeholder="Enter your name" required>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Your Email</label>
                            <input type="email" class="form-control" id="email"
                                placeholder="Enter your email" required>
                        </div>

                        <div class="mb-3">
                            <label for="subject" class="form-label">Subject</label>
                            <input type="text" class="form-control" id="subject"
                                placeholder="What is this about?" required>
                        </div>

                        <div class="mb-3">
                            <label for="message" class="form-label">Message</label>
                            <textarea class="form-control" id="message" rows="5"
                                placeholder="Write your message here..." required></textarea>
                        </div>

                        <button type="submit" class="btn btn-info w-100">
                            Send Message <i class="fas fa-paper-plane"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <p>© 2026 Rizky Dharma Setia. All Rights Reserved.</p>
    </footer>
</main>

@endsection
