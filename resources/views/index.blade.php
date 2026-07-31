@extends('layouts.app')

@section('meta')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Hackathon - Build The Future</title>
    <link rel="icon" href="{{ asset('Assets/images/favicon.png') }}">

    <meta name="description"
        content="Join 500+ developers, designers, and innovators for the ultimate hackathon experience. Transform ideas into reality.">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('Assets/css/style.css') }}?v=1.4.0">

    <link
        href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=Inter:wght@400;500;600&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">

    {{-- owl --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css" />
@endsection


@section('content')


    <!-- Hero Section -->

    <section class="hero" id="hero">
        <div class="hero-glow hero-glow-1"></div>
        <div class="hero-glow hero-glow-2"></div>
        <div class="container">
            <div class="hero-slider-container">
                <div id="carouselExampleFade" class="carousel slide " data-bs-ride="carousel">

                    <div class="carousel-indicators">
                        <button type="button" data-bs-target="#carouselExampleFade" data-bs-slide-to="0"
                            class="active"></button>
                        <button type="button" data-bs-target="#carouselExampleFade" data-bs-slide-to="1"></button>
                        <button type="button" data-bs-target="#carouselExampleFade" data-bs-slide-to="2"></button>
                    </div>

                    <div class="carousel-inner">
                        <div class="carousel-item active" data-bs-interval="5000">
                            <div class="hero-content">
                                <h1>
                                    <span class="text-white">BUILD THE</span><br>
                                    <span class="gradient-text glow-text">FUTURE</span>
                                </h1>
                                <p class="hero-description">
                                    Trionova's flagship student hackathon brings together the sharpest minds in tech —
                                    developers, designers, and data scientists — for 24 hours of building, mentorship, and
                                    real prizes. Open to all CS students, freshers to final year.
                                </p>

                                <div class="hero-stats">
                                    <div class="stat-item">
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2">
                                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                                            <line x1="16" y1="2" x2="16" y2="6" />
                                            <line x1="8" y1="2" x2="8" y2="6" />
                                            <line x1="3" y1="10" x2="21" y2="10" />
                                        </svg>
                                        <span id="bootcamp-date"></span>
                                    </div>
                                    <div class="stat-item">
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="2">
                                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" />
                                            <circle cx="12" cy="10" r="3" />
                                        </svg>
                                        <span>online</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="carousel-item" data-bs-interval="5000">
                            <div class="hero-content-flex">
                                <div class="hero-content-2">
                                    <h1>
                                        <span class="text-white">FUTURE WITH</span><br>
                                        <span class="gradient-text glow-text">AGENTIC AI</span>
                                    </h1>
                                    <p class="hero-description-2">
                                        Join 500+ developers, designers, and innovators in redefining intelligent systems.
                                        Create autonomous AI agents that think, decide, and act — transforming ideas into
                                        real-world impact.
                                    </p>

                                    <div class="hero-buttons">
                                        <a href="{{ url('/agentic-ai') }}">
                                            <button class="btn btn-gradiant btn-lg glow-box">
                                                Explore Now
                                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="2">
                                                    <path d="M5 12h14M12 5l7 7-7 7" />
                                                </svg>
                                            </button>
                                        </a>
                                    </div>

                                    <!-- RIGHT IMAGE -->
                                    <div class="hero-image">
                                        <img src="{{ asset('Assets/Images/hero/agentic-ai.png') }}" alt="Hero Image">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="carousel-item" data-bs-interval="5000">
                            <div class="hero-content-flex">
                                <div class="hero-content-2">
                                    <h1>
                                        <span class="text-white">FUTURE WITH</span><br>
                                        <span class="gradient-text glow-text">GENERATIVE AI</span>
                                    </h1>
                                    <p class="hero-description-2">
                                        Join 500+ developers, designers, and innovators to create AI that generates,
                                        designs, and transforms ideas into reality.
                                    </p>

                                    <div class="hero-buttons">
                                        <a href="{{ url('/agentic-ai') }}">
                                            <button class="btn btn-gradiant btn-lg glow-box">
                                                Explore Now
                                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="2">
                                                    <path d="M5 12h14M12 5l7 7-7 7" />
                                                </svg>
                                            </button>
                                        </a>
                                    </div>

                                    <!-- RIGHT IMAGE -->
                                    <div class="hero-image">
                                        <img src="{{ asset('Assets/Images/hero/gen-ai.png') }}" alt="Hero Image">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="section">
        <div class="container">
            <div class="section-header">
                <h2>About <span class="gradient-text">Trinova</span></h2>
                <div class="row mt-5">
                    <div class="col-12 col-lg-6 mb-5 mb-lg-0">
                        <div class="ratio ratio-16x9">
                            <iframe width="100%"
                                src="https://www.youtube.com/embed/Eap1L4NbMw0?autoplay=1&mute=1&playsinline=1&loop=1&playlist=Eap1L4NbMw0"
                                title="YouTube video player" frameborder="0" allow="autoplay; encrypted-media"
                                allowfullscreen>
                            </iframe>
                        </div>
                    </div>
                    <div class="col-12 col-lg-6">
                        <p class="content">
                            Trionova Hackathon is where computer science students turn textbook knowledge into working
                            products — in just 24 hours. Built by industry practitioners who know what real tech problems
                            look like, this event is designed to challenge you, grow your skills, and connect you with
                            mentors from top companies. Whether you're writing your first line of code or shipping your
                            tenth project, there's a challenge here for you. No teams? No problem. We'll help you find one.
                        </p>
                        <p class="content mt-3">
                            You’ll collaborate in a high-energy environment, solve real-world problems, and push your limits
                            under time pressure. By the end of the hackathon, you won’t just have experience—you’ll have
                            something real to showcase in your portfolio and stand out to recruiters.</p>
                    </div>
                </div>
            </div>

            <div class="features-grid">
                <div class="feature-card glass-card">
                    <div class="feature-icon">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">

                            <!-- Outer scope -->
                            <rect x="3" y="3" width="18" height="18" rx="2" />

                            <!-- Checklist lines -->
                            <path d="M9 8h7" />
                            <path d="M9 12h7" />
                            <path d="M9 16h7" />

                            <!-- Check marks -->
                            <path d="M6 8l1 1 2-2" />
                            <path d="M6 12l1 1 2-2" />
                        </svg>

                    </div>
                    <h3>Expert Mentorship </h3>
                    <p>Get real-time guidance from engineers at top product companies throughout the entire 24 hours. No
                        question is too basic.</p>
                </div>
                <div class="feature-card glass-card">
                    <div class="feature-icon">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">

                            <!-- Core -->
                            <rect x="9" y="9" width="6" height="6" rx="1" />

                            <!-- Resources -->
                            <rect x="3" y="3" width="6" height="6" rx="1" />
                            <rect x="15" y="3" width="6" height="6" rx="1" />
                            <rect x="3" y="15" width="6" height="6" rx="1" />
                            <rect x="15" y="15" width="6" height="6" rx="1" />

                            <!-- Links -->
                            <path d="M9 9l-3-3" />
                            <path d="M15 9l3-3" />
                            <path d="M9 15l-3 3" />
                            <path d="M15 15l3 3" />
                        </svg>


                    </div>
                    <h3>Build Anything</h3>
                    <p>AI, web apps, mobile, data tools, open-source projects — the theme is open-ended so your creativity
                        leads the way.</p>
                </div>
                <div class="feature-card glass-card">
                    <div class="feature-icon">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">

                            <!-- Core team -->
                            <circle cx="12" cy="8" r="3" />
                            <path d="M6 20v-1a6 6 0 0 1 12 0v1" />

                            <!-- On-demand additions -->
                            <circle cx="5" cy="10" r="2" />
                            <circle cx="19" cy="10" r="2" />

                            <!-- Connection lines -->
                            <path d="M7 11l3 2" />
                            <path d="M17 11l-3 2" />
                        </svg>

                    </div>
                    <h3>Team Up Instantly</h3>
                    <p>Solo or squad, we match unparalleled makers together. Form teams of 2–4 and start hacking from day
                        one.
                    </p>
                </div>
                <div class="feature-card glass-card">
                    <div class="feature-icon">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2">
                            <path d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6" />
                            <path d="M18 9h1.5a2.5 2.5 0 0 0 0-5H18" />
                            <path d="M4 22h16" />
                            <path d="M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22" />
                            <path d="M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22" />
                            <path d="M18 2H6v7a6 6 0 0 0 12 0V2Z" />
                        </svg>
                    </div>
                    <h3>Win Real Prizes</h3>
                    <p>₹40,000+ in cash prizes, internship referrals, swag kits, and certificates recognised by hiring
                        partners.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Roadmap Section -->
    <section id="roadmap" class="section">
        <div class="position-relative">
            <div class="timeline-line"></div>
            <div class="container">
                <div class="section-header">
                    <h2>Event <span class="gradient-text">Roadmap</span></h2>
                    <p>24-Hour Schedule — Every moment counts. Here's your hackathon timeline. </p>
                </div>

                {{-- <div class="timeline">
                    <div class="timeline-item left">
                        <div class="timeline-content glass-card">
                            <div class="timeline-meta">
                                <span class="timeline-date">February 5</span>
                                <span class="timeline-dot">•</span>
                                <span class="timeline-time">9:00 AM</span>
                            </div>
                            <div class="row">
                                <div class="col-3">
                                    <div class="d-flex justify-content-center align-items-center h-100 w-100">
                                        <img src="{{ asset('Assets/Images/Roadmap/kick-off.png') }}" alt="">
                                    </div>
                                </div>
                                <div class="col-9">
                                    <h3>Kickoff & Team Formation</h3>
                                    <p>
                                        Welcome by the TriNova team, keynotes from engineering leads, and guided team
                                        formation for solo participants. Get your dev environment ready. 
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="timeline-node"></div>
                    </div>
                    <div class="timeline-item right">
                        <div class="timeline-content glass-card">
                            <div class="timeline-meta">
                                <span class="timeline-date">February 5</span>
                                <span class="timeline-dot">•</span>
                                <span class="timeline-time">11:00 AM</span>
                            </div>
                            <div class="row">
                                <div class="col-9">
                                    <h3>Hacking Begins</h3>
                                    <p>Problem statements released. Pick your track, form your plan, and start shipping.
                                        Mentors go live on Discord for real-time support. </p>
                                </div>
                                <div class="col-3">
                                    <div class="d-flex justify-content-center align-items-center h-100 w-100">
                                        <img src="{{ asset('Assets/Images/Roadmap/hacking.png') }}" alt="">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="timeline-node"></div>
                    </div>
                    <div class="timeline-item left">
                        <div class="timeline-content glass-card">
                            <div class="timeline-meta">
                                <span class="timeline-date">February 5</span>
                                <span class="timeline-dot">•</span>
                                <span class="timeline-time">6:00 PM</span>
                            </div>
                            <div class="row">
                                <div class="col-3">
                                    <div class="d-flex justify-content-center align-items-center h-100 w-100">
                                        <img src="{{ asset('Assets/Images/Roadmap/live-workshop.png') }}" alt="">
                                    </div>
                                </div>
                                <div class="col-9">
                                    <h3> Live Workshop</h3>
                                    <p>Hands-on session by TriNova tech leads. Topics: Building with Generative AI APIs,
                                        rapid prototyping with no-code tools, and shipping an MVP in under 12 hours.</p>
                                </div>
                            </div>
                        </div>
                        <div class="timeline-node"></div>
                    </div>
                    <div class="timeline-item right">
                        <div class="timeline-content glass-card">
                            <div class="timeline-meta">
                                <span class="timeline-date">February 6</span>
                                <span class="timeline-dot">•</span>
                                <span class="timeline-time">12:00 PM</span>
                            </div>
                            <div class="row">
                                <div class="col-9">
                                    <h3>Midnight Check-in </h3>
                                    <p>Optional progress check with assigned mentors. Share your demo link and get early
                                        feedback before the final push.</p>
                                </div>
                                <div class="col-3">
                                    <div class="d-flex justify-content-center align-items-center h-100 w-100">
                                        <img src="{{ asset('Assets/Images/Roadmap/midnight.png') }}" alt="">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="timeline-node"></div>
                    </div>
                    <div class="timeline-item left">
                        <div class="timeline-content glass-card">
                            <div class="timeline-meta">
                                <span class="timeline-date">February 6</span>
                                <span class="timeline-dot">•</span>
                                <span class="timeline-time">8:00 PM</span>
                            </div>
                            <div class="row">
                                <div class="col-3">
                                    <div class="d-flex justify-content-center align-items-center h-100 w-100">
                                        <img src="{{ asset('Assets/Images/Roadmap/surprise.png') }}" alt="">
                                    </div>
                                </div>
                                <div class="col-9">
                                    <h3>Surprise Mini-Challenge </h3>
                                    <p> A 60-minute speed challenge drops at 2 AM. Fastest working solution wins a bonus
                                        prize. Caffeine recommended.</p>
                                </div>
                            </div>
                        </div>
                        <div class="timeline-node"></div>
                    </div>
                    <div class="timeline-item right">
                        <div class="timeline-content glass-card">
                            <div class="timeline-meta">
                                <span class="timeline-date">February 7</span>
                                <span class="timeline-dot">•</span>
                                <span class="timeline-time">9:00 AM</span>
                            </div>
                            <div class="row">
                                <div class="col-9">
                                    <h3>Submission Deadline</h3>
                                    <p>Upload your project to Devpost. Include your GitHub repo, a 2-minute demo video, and
                                        a short problem statement. Judging begins immediately after.</p>
                                </div>
                                <div class="col-3">
                                    <div class="d-flex justify-content-center align-items-center h-100 w-100">
                                        <img src="{{ asset('Assets/Images/Roadmap/deadline.png') }}" alt="">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="timeline-node"></div>
                    </div>
                    <div class="timeline-item left">
                        <div class="timeline-content glass-card">
                            <div class="timeline-meta">
                                <span class="timeline-date">February 7</span>
                                <span class="timeline-dot">•</span>
                                <span class="timeline-time">2:00 PM</span>
                            </div>
                            <div class="row">
                                <div class="col-3">
                                    <div class="d-flex justify-content-center align-items-center h-100 w-100">
                                        <img src="{{ asset('Assets/Images/Roadmap/demo-day.png') }}" alt="">
                                    </div>
                                </div>
                                <div class="col-9">
                                    <h3>Demo Day</h3>
                                    <p>Top 10 teams present live to a panel of judges from the industry. 5 minutes to demo,
                                        3 minutes for Q&A. All participants can attend and watch.</p>
                                </div>
                            </div>
                        </div>
                        <div class="timeline-node"></div>
                    </div>
                    <div class="timeline-item right">
                        <div class="timeline-content glass-card">
                            <div class="timeline-meta">
                                <span class="timeline-date">February 7</span>
                                <span class="timeline-dot">•</span>
                                <span class="timeline-time">5:00 PM</span>
                            </div>
                            <div class="row">
                                <div class="col-9">
                                    <h3>Awards & Closing</h3>
                                    <p>Winners announced live. Prizes distributed, certificates issued on the spot, and
                                        shoutouts for every team. The best projects get featured on Trinova's website.</p>
                                </div>
                                <div class="col-3">
                                    <div class="d-flex justify-content-center align-items-center h-100 w-100">
                                        <img src="{{ asset('Assets/Images/Roadmap/awards.png') }}" alt="">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="timeline-node"></div>
                    </div>
                </div> --}}


                <div class="timeline">
                    <div class="timeline-item left">
                        <div class="timeline-content glass-card">
                            <div class="timeline-meta">
                                <span class="timeline-date">February 5</span>
                                <span class="timeline-dot">•</span>
                                <span class="timeline-time">9:00 AM</span>
                            </div>
                            <div class="row">
                                <div class="col-3">
                                    <div class="d-flex justify-content-center align-items-center h-100 w-100">
                                        <img src="{{ asset('Assets/Images/Roadmap/kick-off.png') }}" alt="">
                                    </div>
                                </div>
                                <div class="col-9">
                                    <h3>Kickoff & Team Formation</h3>
                                    <p>
                                        Meet participants, build teams, and prepare your hackathon roadmap.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="timeline-node"></div>
                    </div>
                    <div class="timeline-item right">
                        <div class="timeline-content glass-card">
                            <div class="timeline-meta">
                                <span class="timeline-date">February 5</span>
                                <span class="timeline-dot">•</span>
                                <span class="timeline-time">11:00 AM</span>
                            </div>
                            <div class="row">
                                <div class="col-9">
                                    <h3>Hacking Begins</h3>
                                    <p>
                                        Start building your ideas into real-world AI-powered solutions.
                                    </p>
                                </div>
                                <div class="col-3">
                                    <div class="d-flex justify-content-center align-items-center h-100 w-100">
                                        <img src="{{ asset('Assets/Images/Roadmap/hacking.png') }}" alt="">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="timeline-node"></div>
                    </div>
                    <div class="timeline-item left">
                        <div class="timeline-content glass-card">
                            <div class="timeline-meta">
                                <span class="timeline-date">February 5</span>
                                <span class="timeline-dot">•</span>
                                <span class="timeline-time">6:00 PM</span>
                            </div>
                            <div class="row">
                                <div class="col-3">
                                    <div class="d-flex justify-content-center align-items-center h-100 w-100">
                                        <img src="{{ asset('Assets/Images/Roadmap/live-workshop.png') }}" alt="">
                                    </div>
                                </div>
                                <div class="col-9">
                                    <h3> Live Workshop</h3>
                                    <p>
                                        Learn rapid AI development techniques from industry experts live.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="timeline-node"></div>
                    </div>
                    <div class="timeline-item right">
                        <div class="timeline-content glass-card">
                            <div class="timeline-meta">
                                <span class="timeline-date">February 6</span>
                                <span class="timeline-dot">•</span>
                                <span class="timeline-time">12:00 PM</span>
                            </div>
                            <div class="row">
                                <div class="col-9">
                                    <h3>Demo Day </h3>
                                    <p>
                                        Present your final project to mentors, judges, and participants.
                                    </p>
                                </div>
                                <div class="col-3">
                                    <div class="d-flex justify-content-center align-items-center h-100 w-100">
                                        <img src="{{ asset('Assets/Images/Roadmap/demo-day.png') }}" alt="">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="timeline-node"></div>
                    </div>
                    <div class="timeline-item left">
                        <div class="timeline-content glass-card">
                            <div class="timeline-meta">
                                <span class="timeline-date">February 6</span>
                                <span class="timeline-dot">•</span>
                                <span class="timeline-time">8:00 PM</span>
                            </div>
                            <div class="row">
                                <div class="col-3">
                                    <div class="d-flex justify-content-center align-items-center h-100 w-100">
                                        <img src="{{ asset('Assets/Images/Roadmap/awards.png') }}" alt="">
                                    </div>
                                </div>
                                <div class="col-9">
                                    <h3>Awards & Closing</h3>
                                    <p>
                                        Celebrate winners, network with peers, and wrap up the event.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="timeline-node"></div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Roadmap Section -->


    <!-- Team -->

    <section class="team-section">
        <div class="container text-center">
            <div class="section-header">
                <h2>Your <span class="gradient-text"> Judges & Mentors</span></h2>
                <p>Meet the industry engineers evaluating your work and guiding you through the 24 hours.</p>
            </div>

            <div class="team-carousel-wrapper">

                <button class="team-prev">
                    <i class="bi bi-arrow-left"></i>
                </button>

                <div class="owl-carousel team-carousel">

                    <!-- CARD -->
                    <div class="team-card">
                        <div class="team-image">
                            <img src="{{ asset('Assets/Images/Team/srinath.png') }}" alt="">
                        </div>
                        <div class="team-content">
                            <h4>Srinath Kumar</h4>
                            <span>AI-Engineer & Analyst </span>
                            <p>
                                Building intelligent AI solutions and transforming data into actionable business insights.
                            </p>
                        </div>
                    </div>

                    <!-- CARD -->
                    <div class="team-card">
                        <div class="team-image">
                            <img src="{{ asset('Assets/Images/Team/vennila.jpg') }}" alt="">
                        </div>
                        <div class="team-content">
                            <h4>Vennila</h4>
                            <span>AI ML Developer</span>
                            <p>
                                Designing intelligent ML solutions and AI-driven applications for real-world innovation.
                            </p>
                        </div>
                    </div>

                    <!-- CARD -->
                    <div class="team-card">
                        <div class="team-image">
                            <img src="{{ asset('Assets/Images/Team/hari-prasath.jpg') }}" alt="">
                        </div>
                        <div class="team-content">
                            <h4>Hari Prasath VS</h4>
                            <span>Senior Business Analyst</span>
                            <p>
                                Driving strategic decisions through data analysis, process optimization, and business
                                intelligence.
                            </p>
                        </div>
                    </div>

                    <!-- CARD -->
                    <div class="team-card">
                        <div class="team-image">
                            <img src="{{ asset('Assets/Images/Team/esha-agrawal.png') }}" alt="">
                        </div>
                        <div class="team-content">
                            <h4>Esha Agrawal</h4>
                            <span>Associate AI Engineer</span>
                            <p>
                                Developing smart AI solutions and supporting innovative machine learning applications.
                            </p>
                        </div>
                    </div>

                    <!-- CARD -->
                    <div class="team-card">
                        <div class="team-image">
                            <img src="{{ asset('Assets/Images/Team/zainul.jpg') }}" alt="">
                        </div>
                        <div class="team-content">
                            <h4>Zainul Arshad </h4>
                            <span>Senior Business Analyst </span>
                            <p>
                                Delivering data-driven strategies and insights to accelerate business growth and operational
                                excellence.
                            </p>
                        </div>
                    </div>

                    <!-- CARD -->
                    <div class="team-card">
                        <div class="team-image">
                            <img src="{{ asset('Assets/Images/Team/aarthy.jpg') }}" alt="">
                        </div>
                        <div class="team-content">
                            <h4>Aarthy</h4>
                            <span>Software Developer</span>
                            <p>
                                Building efficient, scalable, and user-focused software solutions for modern digital
                                experiences.
                            </p>
                        </div>
                    </div>

                    <!-- CARD -->
                    <div class="team-card">
                        <div class="team-image">
                            <img src="{{ asset('Assets/Images/Team/tharun-kumar.jpeg') }}" alt="">
                        </div>
                        <div class="team-content">
                            <h4>Tharun Kumar</h4>
                            <span>AI Developer</span>
                            <p>
                                Creating intelligent AI-powered solutions that automate processes and enhance user
                                experiences.
                            </p>
                        </div>
                    </div>

                </div>

                <button class="team-next">
                    <i class="bi bi-arrow-right"></i>
                </button>
            </div>
        </div>
    </section>

    <!-- Team -->

    <section class="section">
        <div class="container">
            <div class="section-header" style="margin-bottom: 120px;">
                <h2>Our <span class="gradient-text">Prize list</span></h2>
                <p>Win Big. Build Bigger. — ₹40,000+ in prizes, internship referrals, and recognition across Trinova's
                    network. </p>
            </div>

            <div class="prizes-wrapper">

                <!-- Runner Up -->
                <div class="prize-card blue">
                    <div class="medal">
                        <svg width="90" height="90" viewBox="0 0 120 120" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <defs>
                                <linearGradient id="silverGradient" x1="0" y1="0" x2="1"
                                    y2="1">
                                    <stop offset="0%" stop-color="#F5F7FA" />
                                    <stop offset="50%" stop-color="#C9D1D9" />
                                    <stop offset="100%" stop-color="#8B949E" />
                                </linearGradient>

                                <filter id="silverGlow">
                                    <feGaussianBlur stdDeviation="3" result="coloredBlur" />
                                    <feMerge>
                                        <feMergeNode in="coloredBlur" />
                                        <feMergeNode in="SourceGraphic" />
                                    </feMerge>
                                </filter>
                            </defs>

                            <!-- Ribbon -->
                            <path d="M45 5 L60 30 L30 30 Z" fill="#5DA9E9" />
                            <path d="M75 5 L60 30 L90 30 Z" fill="#8B949E" />

                            <!-- Medal -->
                            <circle cx="60" cy="70" r="32" fill="url(#silverGradient)"
                                filter="url(#silverGlow)" />

                            <!-- Inner Ring -->
                            <circle cx="60" cy="70" r="26" stroke="#FFFFFF" stroke-width="3"
                                fill="none" />

                            <!-- Number -->
                            <text x="60" y="78" text-anchor="middle" font-size="26" font-weight="800" fill="#1f2933"
                                font-family="Arial, sans-serif">
                                2
                            </text>
                        </svg>

                    </div>
                    <h4>RUNNER UP</h4>
                    <h3>₹15,000</h3>
                    <p>Certificate of Excellence + Trinova Swag Kit + LinkedIn shoutout to our 10K+ follower network</p>
                    <!-- <button>VIEW</button> -->
                </div>

                <!-- Champion -->
                <div class="prize-card gold featured">
                    <div class="medal">
                        <svg width="90" height="90" viewBox="0 0 120 120" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <defs>
                                <linearGradient id="goldGradient" x1="0" y1="0" x2="1"
                                    y2="1">
                                    <stop offset="0%" stop-color="#FFD700" />
                                    <stop offset="50%" stop-color="#FFB800" />
                                    <stop offset="100%" stop-color="#C99700" />
                                </linearGradient>

                                <filter id="glow">
                                    <feGaussianBlur stdDeviation="4" result="coloredBlur" />
                                    <feMerge>
                                        <feMergeNode in="coloredBlur" />
                                        <feMergeNode in="SourceGraphic" />
                                    </feMerge>
                                </filter>
                            </defs>

                            <!-- Ribbon -->
                            <path d="M45 5 L60 30 L30 30 Z" fill="#1E90FF" />
                            <path d="M75 5 L60 30 L90 30 Z" fill="#FF4D4D" />

                            <!-- Medal Circle -->
                            <circle cx="60" cy="70" r="32" fill="url(#goldGradient)"
                                filter="url(#glow)" />

                            <!-- Inner Ring -->
                            <circle cx="60" cy="70" r="26" stroke="#FFF3B0" stroke-width="3"
                                fill="none" />

                            <!-- Number -->
                            <text x="60" y="78" text-anchor="middle" font-size="28" font-weight="800" fill="#1a1a1a"
                                font-family="Arial, sans-serif">
                                1
                            </text>
                        </svg>

                    </div>
                    <h4>CHAMPION</h4>
                    <h3>₹20,000</h3>
                    <p> Internship referral at Trinova + Feature on our website + Winner Certificate + Exclusive Trinova
                        Swag Kit</p>
                    <!-- <button>VIEW</button> -->
                </div>

                <!-- 2nd Runner Up -->
                <div class="prize-card red">
                    <div class="medal">
                        <svg width="90" height="90" viewBox="0 0 120 120" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <defs>
                                <linearGradient id="bronzeGradient" x1="0" y1="0" x2="1"
                                    y2="1">
                                    <stop offset="0%" stop-color="#F6C28B" />
                                    <stop offset="50%" stop-color="#CD7F32" />
                                    <stop offset="100%" stop-color="#8C4A1E" />
                                </linearGradient>

                                <filter id="bronzeGlow">
                                    <feGaussianBlur stdDeviation="3" result="coloredBlur" />
                                    <feMerge>
                                        <feMergeNode in="coloredBlur" />
                                        <feMergeNode in="SourceGraphic" />
                                    </feMerge>
                                </filter>
                            </defs>

                            <!-- Ribbon -->
                            <path d="M45 5 L60 30 L30 30 Z" fill="#FF7A7A" />
                            <path d="M75 5 L60 30 L90 30 Z" fill="#CD7F32" />

                            <!-- Medal -->
                            <circle cx="60" cy="70" r="32" fill="url(#bronzeGradient)"
                                filter="url(#bronzeGlow)" />

                            <!-- Inner Ring -->
                            <circle cx="60" cy="70" r="26" stroke="#FFE2C1" stroke-width="3"
                                fill="none" />

                            <!-- Number -->
                            <text x="60" y="78" text-anchor="middle" font-size="26" font-weight="800" fill="#2A140A"
                                font-family="Arial, sans-serif">
                                3
                            </text>
                        </svg>

                    </div>
                    <h4>2ND RUNNER UP</h4>
                    <h3>₹5,000</h3>
                    <p>Participation Certificate + Featured on Trinova's "Hackers to Watch" leaderboard</p>
                    <!-- <button>VIEW</button> -->
                </div>

            </div>
        </div>
    </section>



    <!-- Registration Section -->
    <section id="register" class="section">
        <div class="hero-pattern-overlay"></div>

        <div class="hackathon-register">
            <div class="hackathon-overlay"></div>

            <div class="hackathon-content">
                <div class="section-header mb-2">
                    <h2>Ready to <span class="gradient-text">Hack?</span></h2>
                    <p>Your 24 Hours Start Here. </p>
                </div>

                <p>
                    Registration is free and open to all — B.Tech, BCA, MCA, BSc, MBA and related fields. Solo participants
                    welcome. Spots are limited to 500.
                </p>

                <a href="/form" class="btn btn-primary btn-lg glow-box">
                    Register Now
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2">
                        <path d="M5 12h14M12 5l7 7-7 7" />
                    </svg>
                </a>
            </div>
        </div>
    </section>


    <!-- Sponsors Section -->
    <section id="sponsors" class="section">
        <div class="container">
            <div class="section-header">
                <h2>Our <span class="gradient-text">Sponsors</span></h2>
                <p>Trusted by the world's fastest growing companies.</p>
            </div>


            <div class="sponsor-slider">
                <div class="slider-track">

                    <!-- ===== SET 1 ===== -->
                    {{-- <div class="sponsor">
                        <div class="sponsor-card sponsor-platinum gradient-border"><img
                                src="{{ asset('Assets/Images/Sponsors/client1.jpg') }}"></div>
                    </div> --}}
                    <div class="sponsor">
                        <div class="sponsor-card sponsor-platinum gradient-border"><img
                                src="{{ asset('Assets/Images/Sponsors/client2.jpg') }}"></div>
                    </div>
                    <div class="sponsor">
                        <div class="sponsor-card sponsor-platinum gradient-border"><img
                                src="{{ asset('Assets/Images/Sponsors/client3.jpg') }}"></div>
                    </div>
                    <div class="sponsor">
                        <div class="sponsor-card sponsor-platinum gradient-border"><img
                                src="{{ asset('Assets/Images/Sponsors/client4.jpg') }}"></div>
                    </div>
                    <div class="sponsor">
                        <div class="sponsor-card sponsor-platinum gradient-border"><img
                                src="{{ asset('Assets/Images/Sponsors/client5.jpg') }}"></div>
                    </div>
                    <div class="sponsor">
                        <div class="sponsor-card sponsor-platinum gradient-border"><img
                                src="{{ asset('Assets/Images/Sponsors/client6.jpg') }}"></div>
                    </div>
                    <div class="sponsor">
                        <div class="sponsor-card sponsor-platinum gradient-border"><img
                                src="{{ asset('Assets/Images/Sponsors/client7.png') }}"></div>
                    </div>
                    <div class="sponsor">
                        <div class="sponsor-card sponsor-platinum gradient-border"><img
                                src="{{ asset('Assets/Images/Sponsors/client8.jpg') }}"></div>
                    </div>
                    <div class="sponsor">
                        <div class="sponsor-card sponsor-platinum gradient-border"><img
                                src="{{ asset('Assets/Images/Sponsors/client9.jpg') }}"></div>
                    </div>
                    <div class="sponsor">
                        <div class="sponsor-card sponsor-platinum gradient-border"><img
                                src="{{ asset('Assets/Images/Sponsors/client10.jpg') }}"></div>
                    </div>
                    <div class="sponsor">
                        <div class="sponsor-card sponsor-platinum gradient-border"><img
                                src="{{ asset('Assets/Images/Sponsors/client11.webp') }}"></div>
                    </div>
                    <div class="sponsor">
                        <div class="sponsor-card sponsor-platinum gradient-border"><img
                                src="{{ asset('Assets/Images/Sponsors/client12.webp') }}"></div>
                    </div>
                    <div class="sponsor">
                        <div class="sponsor-card sponsor-platinum gradient-border"><img
                                src="{{ asset('Assets/Images/Sponsors/client16.webp') }}"></div>
                    </div>
                    <div class="sponsor">
                        <div class="sponsor-card sponsor-platinum gradient-border"><img
                                src="{{ asset('Assets/Images/Sponsors/client17.png') }}"></div>
                    </div>
                    <div class="sponsor">
                        <div class="sponsor-card sponsor-platinum gradient-border"><img
                                src="{{ asset('Assets/Images/Sponsors/client18.png') }}"></div>
                    </div>

                    <!-- ===== SET 2 (DUPLICATE) ===== -->
                    {{-- <div class="sponsor">
                        <div class="sponsor-card sponsor-platinum gradient-border"><img
                                src="{{ asset('Assets/Images/Sponsors/client1.jpg') }}"></div>
                    </div> --}}
                    <div class="sponsor">
                        <div class="sponsor-card sponsor-platinum gradient-border"><img
                                src="{{ asset('Assets/Images/Sponsors/client2.jpg') }}"></div>
                    </div>
                    <div class="sponsor">
                        <div class="sponsor-card sponsor-platinum gradient-border"><img
                                src="{{ asset('Assets/Images/Sponsors/client3.jpg') }}"></div>
                    </div>
                    <div class="sponsor">
                        <div class="sponsor-card sponsor-platinum gradient-border"><img
                                src="{{ asset('Assets/Images/Sponsors/client4.jpg') }}"></div>
                    </div>
                    <div class="sponsor">
                        <div class="sponsor-card sponsor-platinum gradient-border"><img
                                src="{{ asset('Assets/Images/Sponsors/client5.jpg') }}"></div>
                    </div>
                    <div class="sponsor">
                        <div class="sponsor-card sponsor-platinum gradient-border"><img
                                src="{{ asset('Assets/Images/Sponsors/client6.jpg') }}"></div>
                    </div>
                    <div class="sponsor">
                        <div class="sponsor-card sponsor-platinum gradient-border"><img
                                src="{{ asset('Assets/Images/Sponsors/client7.png') }}"></div>
                    </div>
                    <div class="sponsor">
                        <div class="sponsor-card sponsor-platinum gradient-border"><img
                                src="{{ asset('Assets/Images/Sponsors/client8.jpg') }}"></div>
                    </div>
                    <div class="sponsor">
                        <div class="sponsor-card sponsor-platinum gradient-border"><img
                                src="{{ asset('Assets/Images/Sponsors/client9.jpg') }}"></div>
                    </div>
                    <div class="sponsor">
                        <div class="sponsor-card sponsor-platinum gradient-border"><img
                                src="{{ asset('Assets/Images/Sponsors/client10.jpg') }}"></div>
                    </div>
                    <div class="sponsor">
                        <div class="sponsor-card sponsor-platinum gradient-border"><img
                                src="{{ asset('Assets/Images/Sponsors/client11.webp') }}"></div>
                    </div>
                    <div class="sponsor">
                        <div class="sponsor-card sponsor-platinum gradient-border"><img
                                src="{{ asset('Assets/Images/Sponsors/client12.webp') }}"></div>
                    </div>
                    <div class="sponsor">
                        <div class="sponsor-card sponsor-platinum gradient-border"><img
                                src="{{ asset('Assets/Images/Sponsors/client16.webp') }}"></div>
                    </div>
                    <div class="sponsor">
                        <div class="sponsor-card sponsor-platinum gradient-border"><img
                                src="{{ asset('Assets/Images/Sponsors/client17.png') }}"></div>
                    </div>
                    <div class="sponsor">
                        <div class="sponsor-card sponsor-platinum gradient-border"><img
                                src="{{ asset('Assets/Images/Sponsors/client18.png') }}"></div>
                    </div>

                </div>
            </div>


        </div>
    </section>

    <!--  -->
@endsection


@section('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <script>
        new Swiper('.sponsor-swiper', {
            slidesPerView: 'auto',
            spaceBetween: 50,
            loop: true,
            speed: 4000,
            autoplay: {
                delay: 0,
                disableOnInteraction: false
            },
            freeMode: true,
            freeModeMomentum: false
        });
    </script>

    <script>
        $(document).ready(function() {

            var owl = $('.team-carousel');

            owl.owlCarousel({
                loop: true,
                margin: 20,
                nav: false,
                dots: false,
                autoplay: true,
                autoplayTimeout: 3000,
                responsive: {
                    0: {
                        items: 1
                    },
                    576: {
                        items: 2
                    },
                    768: {
                        items: 3
                    },
                    1200: {
                        items: 4
                    }
                }
            });

            $('.team-next').click(function() {
                owl.trigger('next.owl.carousel');
            });

            $('.team-prev').click(function() {
                owl.trigger('prev.owl.carousel');
            });

        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            // First event starts on June 12, 2026 at 7 PM
            const baseDate = new Date('2026-06-12T19:00:00');

            const now = new Date();

            let currentDate = new Date(baseDate);

            // Move forward by 2 days whenever the event date passes
            while (currentDate <= now) {
                currentDate.setDate(currentDate.getDate() + 2);
            }

            const day = currentDate.getDate();

            const suffix =
                day % 10 === 1 && day !== 11 ? 'st' :
                day % 10 === 2 && day !== 12 ? 'nd' :
                day % 10 === 3 && day !== 13 ? 'rd' : 'th';

            const month = currentDate.toLocaleString('en-US', {
                month: 'long'
            });

            document.getElementById('bootcamp-date').textContent =
                `${month} ${day}${suffix}, ${currentDate.getFullYear()} | 24 Hours`;

        });
    </script>
@endsection


