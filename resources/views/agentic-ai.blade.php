@extends('layouts.app')

@section('meta')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <!-- Owl Carousel CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/owl.carousel@2.3.4/dist/assets/owl.carousel.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/owl.carousel@2.3.4/dist/assets/owl.theme.default.min.css">


    <link rel="stylesheet" href="{{ asset('Assets/css/pages.css') }}?v=1.4.0">
@endsection


@section('content')
    <!-- Hero Section -->

    <section class="hero">
        <div class="hero-glow hero-glow-1"></div>
        <div class="hero-glow hero-glow-2"></div>
        <div class="container">
            <div class="row g-5">
                <div class="col-12 col-lg-6">
                    <!-- LEFT CONTENT -->
                    <div class="hero-content">
                        <h1>
                            <span class="text-white">Build Real</span><br>
                            <span class="gradient-text glow-text"> Industry Projects</span>
                        </h1>

                        <p class="hero-description">
                            Trionova Tech School bridges the gap between academic learning and real-world IT industry needs.
                            Practical, hands-on training programs taught by working professionals — not just theory.
                        </p>

                        <div class="hero-buttons">
                            <a href="#" onclick="openModal()" class="btn btn-gradiant btn-lg">Get Started</a>
                            <a href="#Flagship" class="btn btn-outline btn-lg">Explore Courses</a>
                        </div>

                        <div class="students-trained">
                            <div class="students-avatars">
                                <img src="{{ asset('Assets/Images/Agentic ai/hero/img-1.jpeg') }}" alt="">
                                <img src="{{ asset('Assets/Images/Agentic ai/hero/img-2.jpeg') }}" alt="">
                                <img src="{{ asset('Assets/Images/Agentic ai/hero/img-3.jpeg') }}" alt="">
                                <img src="{{ asset('Assets/Images/Agentic ai/hero/img-4.jpeg') }}" alt="">
                            </div>

                            <div class="students-info">
                                <h4>127K+</h4>
                                <p>STUDENTS TRAINED</p>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="col-12 col-lg-6">
                    <!-- RIGHT VISUAL -->
                    <div class="hero-visual">

                        <!-- Image 1 -->
                        <div class="hero-img img-left">
                            <img src="{{ asset('Assets/Images/Agentic ai/hero/hero-1.png') }}" class="img"
                                alt="Student learning">
                        </div>

                        <!-- Image 2 -->
                        <div class="hero-img-2 hero-img img-right">
                            <img src="{{ asset('Assets/Images/Agentic ai/hero/hero-2.png') }}" class="img"
                                alt="Trainer">
                            <div class="hero-img-card">
                                <div class="row">
                                    <div class="col-4 p-0">
                                        <div class="d-flex justify-content-center align-items-center w-100 h-100">
                                            <img src="{{ asset('Assets/Images/Agentic ai/hero/expert-trainer.png') }}"
                                                class="card-img" alt="">
                                        </div>
                                    </div>
                                    <div class="col-8">
                                        <span class="num">80+</span>
                                        <p class="m-0">Expert Trainers</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

    {{-- we work with --}}

    <section class="section">
        <div class="container">
            <div class="section-header">
                <h2>We <span class="gradient-text">Work With</span></h2>
                <p>Learning, and building. Here's what to expect. </p>
            </div>

            <div class="grid-container">
                <div class="sponsor-card sponsor-platinum gradient-border">
                    <img src="{{ asset('Assets/Images/Sponsors/client2.jpg') }}">
                </div>
                <div class="sponsor-card sponsor-platinum gradient-border">
                    <img src="{{ asset('Assets/Images/Sponsors/client3.jpg') }}">
                </div>
                <div class="sponsor-card sponsor-platinum gradient-border">
                    <img src="{{ asset('Assets/Images/Sponsors/ride.png') }}">
                </div>
                <div class="sponsor-card sponsor-platinum gradient-border">
                    <img src="{{ asset('Assets/Images/Sponsors/client4.jpg') }}">
                </div>
                <div class="sponsor-card sponsor-platinum gradient-border">
                    <img src="{{ asset('Assets/Images/Sponsors/client5.jpg') }}">
                </div>
                <div class="sponsor-card sponsor-platinum gradient-border">
                    <img src="{{ asset('Assets/Images/Sponsors/client6.jpg') }}">
                </div>
                <div class="sponsor-card sponsor-platinum gradient-border">
                    <img src="{{ asset('Assets/Images/Sponsors/client7.png') }}">
                </div>
                <div class="sponsor-card sponsor-platinum gradient-border">
                    <img src="{{ asset('Assets/Images/Sponsors/client8.jpg') }}">
                </div>
                <div class="sponsor-card sponsor-platinum gradient-border">
                    <img src="{{ asset('Assets/Images/Sponsors/client9.jpg') }}">
                </div>
                <div class="sponsor-card sponsor-platinum gradient-border">
                    <img src="{{ asset('Assets/Images/Sponsors/client10.jpg') }}">
                </div>
                <div class="sponsor-card sponsor-platinum gradient-border">
                    <img src="{{ asset('Assets/Images/Sponsors/client11.webp') }}">
                </div>
                <div class="sponsor-card sponsor-platinum gradient-border">
                    <img src="{{ asset('Assets/Images/Sponsors/client12.webp') }}">
                </div>
                <div class="sponsor-card sponsor-platinum gradient-border">
                    <img src="{{ asset('Assets/Images/Sponsors/client16.webp') }}">
                </div>
                <div class="sponsor-card sponsor-platinum gradient-border">
                    <img src="{{ asset('Assets/Images/Sponsors/client17.png') }}">
                </div>
                <div class="sponsor-card sponsor-platinum gradient-border">
                    <img src="{{ asset('Assets/Images/Sponsors/client18.png') }}">
                </div>
            </div>
        </div>
    </section>

    {{-- we work with --}}


    {{-- program --}}

    <section class="section" id="Flagship">
        <div class="container">
            <div class="section-header2">
                <h2>Our Three <span class="gradient-text"> Flagship</span></h2>
                <div class="header-flex">
                    <p>We offer comprehensive AI education programs designed to equip individuals with the skills to
                        harness the power of artificial intelligence.</p>
                    <a href="#" onclick="openModal()" class="btn btn-gradiant btn-md glow-box">
                        View All Program
                    </a>
                </div>
            </div>


            <div class="program-cards-container">
                <div class="row g-4">
                    <div class="col-12 col-lg-4">
                        <div class="program-item">
                            <div class="program-img">
                                <img src="{{ asset('Assets/Images/Agentic ai/program/agentic-ai.png') }}" alt="">
                                <div class="progarm-price">₹1299</div>
                            </div>
                            <div class="duration">🔥Most In-Demand</div>
                            <h2 class="text-white">Agentic AI</h2>
                            <p>
                                Learn to build autonomous AI agents that plan, execute multi-step tasks, and use external
                                tools — the fastest-growing skill in the industry.
                            </p>
                            <ul>
                                <li>LangChain, CrewAI, AutoGen frameworks</li>
                                <li>Tool use, memory & planning architectures</li>
                                <li>Deploy agents to production environments</li>
                                <li>Real client use-cases & projects</li>
                            </ul>

                            <p>4 Weeks · Mentored Live Online</p>

                            <div class="staff-main">
                                <button class="btn btn-gradiant w-100 btn-md glow-box open-program"
                                    data-program="agentic">
                                    View Full Details ↗
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-lg-4">
                        <div class="program-item">
                            <div class="program-img">
                                <img src="{{ asset('Assets/Images/Agentic ai/program/gen-ai.png') }}" alt="">
                                <div class="progarm-price">₹1999</div>
                            </div>
                            <div class="duration">⚡ High-Value Skill</div>
                            <h2 class="text-white">Generative AI</h2>
                            <p>
                                From prompt engineering to fine-tuning LLMs and building RAG systems — master the full
                                generative AI stack and ship real products.
                            </p>
                            <ul>
                                <li>GPT-4o, Claude, Gemini mastery</li>
                                <li>RAG pipelines with vector databases</li>
                                <li>Fine-tuning & model customization</li>
                                <li>Build & launch your own AI SaaS</li>
                            </ul>

                            <p>5 Weeks · Mentored Live Online</p>

                            <div class="staff-main">
                                <button class="btn btn-gradiant w-100 btn-md glow-box open-program" data-program="genai">
                                    View Full Details ↗
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-lg-4">
                        <div class="program-item">
                            <div class="program-img">
                                <img src="{{ asset('Assets/Images/Agentic ai/program/mystery-ai.png') }}" alt="">
                                <div class="progarm-price">₹2999</div>
                            </div>

                            <div class="duration">🏆 Complete Package</div>
                            <h2 class="text-white">All-in-One AI Mastery</h2>
                            <p>
                                The ultimate AI career transformation — combines Generative AI, Agentic AI, 100+ tools, and
                                a dedicated placement roadmap in one intensive program.
                            </p>
                            <ul>
                                <li>All 9 course areas bundled</li>
                                <li>100+ AI tools for career growth</li>
                                <li>Portfolio of 5+ deployed projects</li>
                                <li>1-on-1 career mentorship sessions</li>
                            </ul>

                            <p>12 Weeks · Mentored + 1-on-1 Career</p>

                            <div class="staff-main">
                                <button class="btn btn-gradiant w-100 btn-md glow-box open-program"
                                    data-program="mastery">
                                    View Full Details ↗
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- program --}}


    {{-- about --}}

    <section class="section">
        <div class="container">

            <div class="row g-4">
                <div class="col-12 col-lg-6">
                    <div class="about-img-main">
                        <img src="{{ asset('Assets/Images/Agentic ai/about/About-main.png') }}" alt="">
                        <div class="about-img-card">
                            <div>5+</div>
                            <span>Years Bridging <br> Industry & Education </span>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-lg-6">
                    <div class="about-content">
                        <div class="section-header-about">
                            <h2>About <span class="gradient-text">Us</span></h2>
                        </div>
                        <h2>Built to bridge the gap between learning & industry.</h2>
                        <p>
                            Trionova Tech School was founded with one mission: to make AI education practical,
                            career-focused, and accessible. Every course is shaped by the real projects Trionova's engineers
                            work on daily — so students don't just learn concepts, they build with them.
                        </p>
                        <ul>
                            <li>Industry-aligned curriculum updated regularly </li>
                            <li>Live projects & coding practice from week one </li>
                            <li>Mentors who are active software professionals </li>
                            <li>Portfolio-first approach to job readiness </li>
                            <li>Short-term, high-impact bootcamp formats </li>
                            <li>Real client use-cases, not textbook examples </li>
                        </ul>
                        <a href="#" onclick="openModal()" class="btn btn-gradiant btn-md glow-box">
                            Read More
                        </a>
                        <div class="about-split-main">
                            <div class="about-split-item">
                                <img src="{{ asset('Assets/Images/Agentic ai/about/students-trained.png') }}"
                                    alt="">
                                <div>
                                    <h2>127K+</h2>
                                    <span>Students Trained </span>
                                </div>
                            </div>
                            <div class="about-split-item">
                                <img src="{{ asset('Assets/Images/Agentic ai/about/ai-tools.png') }}" alt="">
                                <div>
                                    <h2>100+</h2>
                                    <span>AI Tools in Curriculum </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- about --}}


    {{-- Trainers --}}

    <section class="section">
        <div class="container">

            <div class="section-header">
                <h2>Our <span class="gradient-text">Expert Mentors </span></h2>
                <p>Every trainer at Trionova Tech School is a working professional from Trionova's core engineering team.
                </p>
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
                                Designing intelligent machine learning solutions and AI-driven applications for real-world
                                innovation.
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


    {{-- Trainers --}}

    {{-- why choose --}}

    <section class="section">
        <div class="container">
            <div class="row g-4">
                <div class="col-12 col-lg-6">
                    <div class="choose-content">
                        <div class="section-header-about">
                            <h2>Why <span class="gradient-text">Choose Us</span></h2>
                        </div>
                        <h1>The best place for AI enthusiasts to grow fast. </h1>
                        <p>
                            The right place to build future-ready AI skills. We combine industry-focused training, expert
                            guidance, and practical experience to help you stay ahead in the AI era.
                        </p>
                        <a href="#" onclick="openModal()" class="btn btn-gradiant btn-lg glow-box">
                            Learn More
                        </a>
                    </div>
                </div>
                <div class="col-12 col-lg-6">
                    <div class="choose-card-container">
                        <div class="row g-4">
                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="choose-card glass-card glow-box">
                                    <div class="choose-img">
                                        <img src="{{ asset('Assets/Images/Agentic ai/choose/hands-on.png') }}"
                                            alt="">
                                    </div>
                                    <h3>Hands-On Learning </h3>
                                    <p>Learn through real-time projects and practical implementation.</p>
                                </div>
                            </div>
                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="choose-card glass-card glow-box">
                                    <div class="choose-img">
                                        <img src="{{ asset('Assets/Images/Agentic ai/choose/industry.png') }}"
                                            alt="">
                                    </div>
                                    <h3>Industry Training</h3>
                                    <p>Curriculum designed based on current AI industry demands.</p>
                                </div>
                            </div>
                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="choose-card glass-card glow-box">
                                    <div class="choose-img">
                                        <img src="{{ asset('Assets/Images/Agentic ai/choose/expert.png') }}"
                                            alt="">
                                    </div>
                                    <h3>Expert Mentorship</h3>
                                    <p>Get guidance from experienced AI professionals and developers.</p>
                                </div>
                            </div>
                            <div class="col-12 col-md-6 col-lg-6">
                                <div class="choose-card glass-card glow-box">
                                    <div class="choose-img">
                                        <img src="{{ asset('Assets/Images/Agentic ai/choose/career.png') }}"
                                            alt="">
                                    </div>
                                    <h3>Career-Driven</h3>
                                    <p>Build job-ready skills with real-world AI development experience.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    {{-- why choose --}}

    {{-- events --}}

    <section class="section">
        <div class="container">
            <div class="section-header">
                <h2>Upcoming <span class="gradient-text">AI Events</span></h2>
                <p>Join live sessions, workshops, and hands-on training led by experts.</p>
            </div>

            <div class="owl-carousel events-carousel">

                <!-- ITEM 1 -->
                <div class="item">
                    <div class="events-card glass-card">
                        <div class="events-img">
                            <img src="{{ asset('Assets/Images/Agentic ai/events/mobile-app.jpg') }}" alt="">
                        </div>
                        <p>Live Event</p>
                        <h5>AI in Mobile App Development </h5>
                        <div class="events-date">
                            <i class="bi bi-calendar"></i>
                            <p class="event-date-display"></p>
                        </div>
                        <hr>
                        <div class="events-date mb-3">
                            <i class="bi bi-clock"></i>
                            <p>7pm to 9 pm</p>
                        </div>
                        {{-- <button class="btn btn-gradiant btn-md glow-box w-100 register-btn"
                            data-event="AI in Mobile App Development">
                            Register Now
                        </button> --}}
                        <button class="btn btn-gradiant btn-md glow-box w-100 register-btn"
                            data-event="AI in Mobile App Development" data-amount="299">
                            Register Now
                        </button>
                    </div>
                </div>

                <div class="item">
                    <div class="events-card glass-card">
                        <div class="events-img">
                            <img src="{{ asset('Assets/Images/Agentic ai/events/web-development.jpg') }}" alt="">
                        </div>
                        <p>Live Event</p>
                        <h5>AI in Web Development </h5>
                        <div class="events-date">
                            <i class="bi bi-calendar"></i>
                            <p class="event-date-display"></p>
                        </div>
                        <hr>
                        <div class="events-date mb-3">
                            <i class="bi bi-clock"></i>
                            <p>7pm to 9 pm</p>
                        </div>
                        {{-- <button class="btn btn-gradiant btn-md glow-box w-100 register-btn"
                            data-event="AI in Web Development">
                            Register Now
                        </button> --}}
                        <button class="btn btn-gradiant btn-md glow-box w-100 register-btn"
                            data-event="AI in Web Development" data-amount="299">
                            Register Now
                        </button>
                    </div>
                </div>

                <div class="item">
                    <div class="events-card glass-card">
                        <div class="events-img">
                            <img src="{{ asset('Assets/Images/Agentic ai/events/AIDS.png') }}" alt="">
                        </div>
                        <p>Live Event</p>
                        <h5>Artificial Intelligence & Data Science </h5>
                        <div class="events-date">
                            <i class="bi bi-calendar"></i>
                            <p class="event-date-display"></p>
                        </div>
                        <hr>
                        <div class="events-date mb-3">
                            <i class="bi bi-clock"></i>
                            <p>7pm to 9 pm</p>
                        </div>
                        {{-- <button class="btn btn-gradiant btn-md glow-box w-100 register-btn"
                            data-event="Artificial Intelligence & Data Science">
                            Register Now
                        </button> --}}
                        <button class="btn btn-gradiant btn-md glow-box w-100 register-btn"
                            data-event="Artificial Intelligence & Data Science" data-amount="299">
                            Register Now
                        </button>
                    </div>
                </div>

                <div class="item">
                    <div class="events-card glass-card">
                        <div class="events-img">
                            <img src="{{ asset('Assets/Images/Agentic ai/events/ui-ux.png') }}" alt="">
                        </div>
                        <p>Live Event</p>
                        <h5>AI in UI/UX Design </h5>
                        <div class="events-date">
                            <i class="bi bi-calendar"></i>
                            <p class="event-date-display"></p>
                        </div>
                        <hr>
                        <div class="events-date mb-3">
                            <i class="bi bi-clock"></i>
                            <p>7pm to 9 pm </p>
                        </div>
                        {{-- <button class="btn btn-gradiant btn-md glow-box w-100 register-btn"
                            data-event="AI in UI/UX Design">
                            Register Now
                        </button> --}}
                        <button class="btn btn-gradiant btn-md glow-box w-100 register-btn"
                            data-event="AI in UI/UX Design" data-amount="299">
                            Register Now
                        </button>
                    </div>
                </div>

                <div class="item">
                    <div class="events-card glass-card">
                        <div class="events-img">
                            <img src="{{ asset('Assets/Images/Agentic ai/events/digital-marketing.jpeg') }}"
                                alt="">
                        </div>
                        <p>Live Event</p>
                        <h5>AI in Digital Marketing</h5>
                        <div class="events-date">
                            <i class="bi bi-calendar"></i>
                            <p class="event-date-display"></p>
                        </div>
                        <hr>
                        <div class="events-date mb-3">
                            <i class="bi bi-clock"></i>
                            <p>7pm to 9 pm </p>
                        </div>
                        {{-- <button class="btn btn-gradiant btn-md glow-box w-100 register-btn"
                            data-event="AI in UI/UX Design">
                            Register Now
                        </button> --}}
                        <button class="btn btn-gradiant btn-md glow-box w-100 register-btn"
                            data-event="AI in Digital Marketing" data-amount="299">
                            Register Now
                        </button>
                    </div>
                </div>

                <div class="item">
                    <div class="events-card glass-card">
                        <div class="events-img">
                            <img src="{{ asset('Assets/Images/Agentic ai/events/ai-tools.jpeg') }}" alt="">
                        </div>
                        <p>Live Event</p>
                        <h5>100+ AI Tools for Career Growth </h5>
                        <div class="events-date">
                            <i class="bi bi-calendar"></i>
                            <p class="event-date-display"></p>
                        </div>
                        <hr>
                        <div class="events-date mb-3">
                            <i class="bi bi-clock"></i>
                            <p>7pm to 10 pm </p>
                        </div>
                        {{-- <button class="btn btn-gradiant btn-md glow-box w-100 register-btn"
                            data-event="AI in UI/UX Design">
                            Register Now
                        </button> --}}
                        <button class="btn btn-gradiant btn-md glow-box w-100 register-btn"
                            data-event="100+ AI Tools for Career Growth" data-amount="299">
                            Register Now
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- events --}}


    {{-- FAQ --}}

    <section class="section">
        <div class="container">
            <div class="row g-4">
                <div class="col-12 col-lg-4">
                    <div class="section-header2">
                        <h2 class="m-0">Frequently asked <span class="gradient-text">question</span></h2>
                    </div>
                    <div class="faq-card glass-card">
                        <p>
                            {{-- <i class="bi bi-envelope-fill"></i> --}}
                            Contact Us:
                        </p>

                        <h4> info@trionova.co</h4>
                    </div>
                </div>
                <div class="col-12 col-lg-8">
                    <div class="accordion faq-accordion" id="faqAccordion">

                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                    Do I need prior coding experience to join?
                                </button>
                            </h2>
                            <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    No. We offer beginner-friendly entry paths for every program. Some advanced modules
                                    assume basic programming — we'll guide you to the right starting point.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" data-bs-toggle="collapse"
                                    data-bs-target="#faq2">
                                    Will I build real projects during the course?
                                </button>
                            </h2>
                            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Yes — always. Every week includes hands-on assignments, live coding sessions, and a
                                    capstone project you can add to your portfolio and GitHub.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" data-bs-toggle="collapse"
                                    data-bs-target="#faq3">
                                    Do you provide certificates after completion?
                                </button>
                            </h2>
                            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Yes. All programs issue industry-recognized certificates backed by Trionova's
                                    professional reputation, verifiable by employers.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" data-bs-toggle="collapse"
                                    data-bs-target="#faq4">
                                    Are classes live or self-paced?
                                </button>
                            </h2>
                            <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Our flagship programs are live, mentor-led cohorts. We also offer recorded sessions for
                                    revisiting classes and self-paced toolkits for independent learners.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" data-bs-toggle="collapse"
                                    data-bs-target="#faq5">
                                    What is the "100x salary" claim about?
                                </button>
                            </h2>
                            <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    AI skills are severely underrepresented in the job market. Our graduates have seen
                                    significant leaps in freelance income and job offers within 30 days of completing
                                    programs.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" data-bs-toggle="collapse"
                                    data-bs-target="#faq6">
                                    What is the "All-in-One AI Mastery" program?
                                </button>
                            </h2>
                            <div id="faq6" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    It's our most comprehensive offering — combining all 9 training areas, 100+ AI tools, 5+
                                    deployed projects, and dedicated 1-on-1 career mentorship in an 8-week elite cohort.
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- FAQ --}}


    {{-- subscribe --}}

    {{-- <section class="section">
        <div class="container">
            <div class="subscribe-card glass-card">
                <div class="section-header">
                    <span>NEWSLETTER</span>
                    <h2>Learn and Grow with <span class="gradient-text">Trionova</span></h2>
                    <p>Get the latest updates, expert insights, and exclusive AI content delivered straight to your inbox.
                    </p>
                </div>
                <form action="">
                    <input type="email" placeholder="Enter your email..." name="" id="">
                    <button class="btn btn-gradiant btn-md glow-box">
                        Subscribe
                    </button>
                </form>

                <!-- Images -->
                <img src="{{ asset('/Assets/Images/Agentic ai/subscribe/img-1.jpg') }}" class="float-img-1"
                    alt="">
                <img src="{{ asset('/Assets/Images/Agentic ai/subscribe/img-2.jpg') }}" class="float-img-2"
                    alt="">
                <img src="{{ asset('/Assets/Images/Agentic ai/subscribe/img-1.jpg') }}" class="float-img-3"
                    alt="">
                <img src="{{ asset('/Assets/Images/Agentic ai/subscribe/img-2.jpg') }}" class="float-img-4"
                    alt="">
            </div>
        </div>
    </section>  --}}


    {{-- subscribe --}}


    {{-- course popup --}}


    <div class="custom-modal2" id="registerModal2">
        <div class="custom-modal-content split-modal glass-card">

            <!-- LEFT IMAGE -->
            <div class="modal-left">
                <img src="{{ asset('Assets/Images/Agentic ai/events/img-1.jpg') }}" alt="Event Image">
                {{-- <div class="overlay-text">
                <h4>Join the Future of AI 🚀</h4>
                <p>Learn. Build. Innovate.</p>
            </div> --}}
            </div>

            <!-- RIGHT FORM -->
            <div class="modal-right">

                <!-- Close -->
                <div class="modal-close">
                    <i class="bi bi-x close-btn"></i>
                </div>

                <h3 class="gradient-text mb-2">Register for Event</h3>
                <p class="mb-3">Fill your details to reserve your seat.</p>


                {{-- <form id="registerForm">
                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                    

                    <div class="form-group">
                        <input type="text" placeholder="Your Name" name="name">
                    </div>

                    <div class="form-group">
                        <input type="email" placeholder="Email" name="email">
                    </div>

                    <div class="form-group">
                        <input type="tel" placeholder="Phone" name="phone">
                    </div>

                    <div class="form-group">
                        <input type="text" name="event" placeholder="Course" id="eventName" readonly>
                    </div>

                    <button type="submit" id="submitBtn" class="btn btn-gradiant w-100 glow-box">
                        Proceed to Payment
                    </button>
                </form> --}}

                <form id="registerForm">
                    <input type="hidden" name="_token" value="{{ csrf_token() }}">
                    <input type="hidden" name="amount" id="eventAmount">
                    <input type="hidden" name="type" id="formType">

                    <div class="form-group">
                        <input type="text" placeholder="Your Name" name="name">
                    </div>

                    <div class="form-group">
                        <input type="email" placeholder="Email" name="email">
                    </div>

                    <div class="form-group">
                        <input type="tel" placeholder="Phone" name="phone">
                    </div>

                    <div class="form-group">
                        <input type="text" name="event" placeholder="Course" id="eventName" readonly>
                    </div>

                    <button type="submit" id="submitBtn" class="btn btn-gradiant w-100 glow-box">
                        Proceed to Payment
                    </button>
                </form>

            </div>

        </div>
    </div>

    {{-- course popup --}}

    {{-- flagship popup --}}

    <div class="flagship-modal" id="flagshipModal">

        <div class="flagship-modal-content glass-card">

            <!-- CLOSE -->
            <div class="flagship-close">
                <i class="bi bi-x"></i>
            </div>

            <!-- HEADER -->
            <div class="flagship-header">
                <span class="flagship-badge">🔥 Most In-Demand</span>
                <h2 class="flagship-title">Agentic AI</h2>
                <p class="flagship-desc">
                    Learn to build autonomous AI agents that plan, execute multi-step tasks,
                    and integrate tools.
                </p>
            </div>

            <!-- STATS -->
            <div class="flagship-stats">
                <div class="flagship-stat">
                    <h3>18,000+</h3>
                    <span>Learners</span>
                </div>
                <div class="flagship-stat">
                    <h3>4.8 ★</h3>
                    <span>Rating</span>
                </div>
                <div class="flagship-stat">
                    <h3>5+</h3>
                    <span>Projects</span>
                </div>
            </div>

            <!-- TOOLS -->
            <div class="flagship-section">
                <h4>Tools & Technologies</h4>
                <div class="flagship-tags">
                    <span>Python</span>
                    <span>LangChain</span>
                    <span>CrewAI</span>
                    <span>AutoGen</span>
                    <span>LangGraph</span>
                    <span>LangFlow</span>
                    <span>LangFuse</span>
                    <span>Pinecone</span>
                    <span>ChromaDB</span>
                    <span>OpenAI API</span>
                    <span>Ollama</span>
                    <span>LangWatch</span>
                </div>
            </div>

            <!-- SKILLS -->
            <div class="flagship-section">
                <h4>Skills you will gain</h4>
                <div class="flagship-skills">
                    <div>✓ Agentic AI Development</div>
                    <div>✓ AI Architecture Design</div>
                    <div>✓ Agentic RAG Implementation</div>
                    <div>✓ Multi-agent Systems</div>
                    <div>✓ AI Observability & LLMOps</div>
                    <div>✓ No/Low Code AI Agents</div>
                    <div>✓ Tool Use & Function Calling</div>
                    <div>✓ Agent Memory & Planning</div>
                </div>
            </div>

            <div class="flagship-section">
                <h4>Curriculum Overview</h4>

                <div class="accordion flagship-accordion" id="curriculumAccordion"></div>
            </div>

            <div class="flagship-section">
                <h4>Career outcomes</h4>

                <div class="flagship-career"></div>
            </div>


            <!-- FOOTER -->
            <div class="flagship-footer">
                <button class="btn btn-outline" onclick="closeFlagshipModal()">← Back</button>

                <button class="btn btn-gradiant open-course-form">
                    Enroll Now ↗
                </button>
            </div>

        </div>
    </div>

    {{-- flagship popup --}}
@endsection


@section('scripts')
    <!-- jQuery (Required) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Owl Carousel JS -->
    <script src="https://cdn.jsdelivr.net/npm/owl.carousel@2.3.4/dist/owl.carousel.min.js"></script>

    <script src="https://sdk.cashfree.com/js/v3/cashfree.js"></script>


    <script>
        document.addEventListener("DOMContentLoaded", function() {

            let form = document.getElementById("registerForm");
            const modal = document.getElementById("registerModal2");
            const closeBtn = document.querySelector(".modal-close");
            const eventInput = document.getElementById("eventName");
            const amountInput = document.getElementById("eventAmount");
            const typeInput = document.getElementById("formType");

            // Open from any button
            document.querySelectorAll(".register-btn, .open-course-form").forEach(btn => {
                btn.addEventListener("click", function() {

                    const title = this.getAttribute("data-event");
                    const amount = this.getAttribute("data-amount");

                    eventInput.value = title;
                    amountInput.value = amount;

                    // detect button source
                    if (this.classList.contains("open-course-form")) {
                        typeInput.value = "flagship";
                    } else {
                        typeInput.value = "event";
                    }

                    modal.classList.add("active");
                });
            });

            // Close
            closeBtn.addEventListener("click", () => {
                modal.classList.remove("active");
                form.reset();
            });

        });
    </script>

    <script>
        const modal = document.getElementById("flagshipModal");

        /* ===============================
        PROGRAM DATA (ALL COURSES)
        ================================ */
        const programData = {

            agentic: {
                badge: "🔥 Most In-Demand",
                title: "Agentic AI",
                amount: "1299",
                desc: "Learn to build autonomous AI agents that plan, execute multi-step tasks, and use external tools — the fastest-growing skill in the industry.",

                stats: ["18,000+", "4.8 ★", "5+"],

                tools: ["Python", "LangChain", "CrewAI", "AutoGen", "LangGraph", "LangFlow", "LangFuse", "Pinecone",
                    "ChromaDB", "OpenAI API", "Ollama", "LangWatch"
                ],

                skills: [
                    "Agentic AI Development",
                    "AI Architecture Design",
                    "Agentic RAG Implementation",
                    "Multi-agent Systems",
                    "AI Observability & LLMOps",
                    "No/Low Code AI Agents",
                    "Tool Use & Function Calling",
                    "Agent Memory & Planning"
                ],

                /* ✅ CURRICULUM */
                curriculum: [{
                        title: "Module 1: Agentic AI Essentials",
                        topics: [
                            "Agentic AI Introduction & Concepts",
                            "AI Agents vs.Agentic AI",
                            "Comparison: Agentic AI vs GenAI vs Traditional AI",
                            "Agentic AI Building Blocks",
                            "Autonomous Agents & Human - in - the - Loop",
                            "Single and Multi - Agent AI Systems",
                            "Overview of Agentic AI Frameworks",
                            "Ethical and Responsible AI",
                            "Agentic AI Best Practices",
                            "Case Studies & Success Stories"
                        ]
                    },
                    {
                        title: "Module 2: LangChain & LangGraph",
                        topics: [
                            "LangChain Core Concepts & Architecture",
                            "Chains, Agents & Tools in LangChain",
                            "Memory Systems & Persistent State",
                            "LangGraph: Stateful Multi - actor Apps",
                            "Building Workflows with Nodes & Edges",
                            "Conditional Routing & Branching Logic",
                            "Streaming & Async Execution",
                            "LangSmith",
                            "for Debugging & Tracing",
                            "Hands - on: LangChain Agent with Tool Use"
                        ]
                    },
                    {
                        title: "Module 3: CrewAI & AutoGen",
                        topics: [
                            "CrewAI Framework Deep Dive",
                            "Designing Crews, Agents & Tasks",
                            "Role - Based Agent Collaboration",
                            "AutoGen: Multi - agent Conversations",
                            "Orchestrator & Sub - agent Patterns",
                            "Human - in - the - loop with AutoGen",
                            "Comparing CrewAI vs AutoGen",
                            "Hands - on: Multi - agent Research System"
                        ]
                    },
                    {
                        title: "Module 4: RAG, Memory & Production",
                        topics: [
                            "Retrieval - Augmented Generation(RAG) Pipelines",
                            "Vector Databases: Pinecone, Chroma, Weaviate",
                            "Agentic RAG with Dynamic Retrieval",
                            "LLMOps & Agent Observability",
                            "LangFuse & LangWatch Monitoring",
                            "Evaluating Agent Performance",
                            "Deploying Agents to Cloud Environments",
                            "API Integration & Webhooks",
                            "Security & Cost Optimization",
                            "Capstone Project: Production AI Agent"
                        ]
                    }
                ],

                /* ✅ CAREERS */
                careers: [{
                        icon: "bi-robot",
                        title: "AI Agent Engineer",
                        desc: "Design and deploy intelligent autonomous agents for real-world tasks"
                    },
                    {
                        icon: "bi-cpu",
                        title: "LLMOps Engineer",
                        desc: "Monitor, evaluate and optimize large language model agents in production"
                    },
                    {
                        icon: "bi-diagram-3",
                        title: "AI Integration Developer",
                        desc: "Connect AI agents to APIs, databases, and enterprise tools"
                    },
                    {
                        icon: "bi-lightbulb",
                        title: "AI Consultant",
                        desc: "Advise organizations on agentic AI adoption and architecture"
                    }
                ]
            },

            genai: {
                badge: "⚡ High-Value Skill",
                title: "Generative AI",
                amount: "1999",
                desc: "From prompt engineering to fine-tuning LLMs and building RAG systems — master the full generative AI stack and ship real products.",

                stats: ["25,000+", "4.9 ★", "6+"],

                tools: ["Python", "GPT-4o", "Claude API", "Gemini", "LangChain", "LlamaIndex", "Pinecone",
                    "Hugging Face", "Streamlit", "FastAPI", "AWS Bedrock", "OpenAI Fine-tuning"
                ],

                skills: [
                    " Prompt Engineering (Advanced)",
                    "RAG Pipeline Development",
                    "LLM Fine-tuning & PEFT",
                    "Vector Database Management",
                    "AI SaaS Product Development",
                    "Model Evaluation & Testing",
                    "Embedding Generation",
                    "Multimodal AI Applications"
                ],

                /* ✅ CURRICULUM */
                curriculum: [{
                        title: "Module 1: Generative AI Fundamentals",
                        topics: [
                            "How LLMs Work: Transformers & Attention",
                            "GPT-4o, Claude, Gemini: Model Comparison",
                            "Prompt Engineering: Zero/Few-shot, CoT",
                            "Advanced Prompting Techniques",
                            "OpenAI & Anthropic API Deep Dive",
                            "Function Calling & Structured Outputs",
                            "Multimodal AI: Text, Image & Audio",
                            "AI Ethics, Bias & Safety",
                            "Building Your First AI App",
                            "Hands-on: GPT-4o-powered Chatbot"
                        ]
                    },
                    {
                        title: "Module 2: RAG Systems & Vector DBs",
                        topics: [
                            "Introduction to Retrieval-Augmented Generation",
                            "Text Chunking & Embedding Strategies",
                            "Vector Databases: Pinecone, Chroma, Weaviate",
                            "Semantic Search & Similarity Metrics",
                            "Building a Full RAG Pipeline",
                            "Re-ranking & Hybrid Search",
                            "Document Loaders & Preprocessing",
                            "Evaluating RAG Quality (RAGAS)",
                            "Hands-on: Document Q&A System"
                        ]
                    },
                    {
                        title: "Module 3: Fine-tuning & Model Customization",
                        topics: [
                            "When to Fine-tune vs. RAG vs. Prompting",
                            "Dataset Preparation & Formatting",
                            "OpenAI Fine-tuning API",
                            "LoRA & QLoRA: Parameter-Efficient Training",
                            "Hugging Face Transformers & PEFT",
                            "Evaluation Metrics for Fine-tuned Models",
                            "Serving Custom Models via API",
                            "Hands-on: Fine-tune a Domain-Specific LLM"
                        ]
                    },
                    {
                        title: "Module 4:  Building & Launching AI SaaS",
                        topics: [
                            "AI Product Design & Architecture",
                            "Building with Streamlit & Gradio",
                            "FastAPI Backend for AI Apps",
                            "User Authentication & Multi-tenancy",
                            "Deploying to AWS / GCP / Azure",
                            "Cost Optimization & Token Management",
                            "LLM Observability & Logging",
                            "Monetization Models for AI Products",
                            "Go-to-Market Strategy for AI SaaS",
                            "Capstone: Launch Your AI SaaS Product"
                        ]
                    }
                ],

                /* ✅ CAREERS */
                careers: [{
                        icon: "bi-cpu",
                        title: "Generative AI Engineer",
                        desc: "Build production-grade AI applications using state-of-the-art LLMs"
                    },
                    {
                        icon: "bi-cpu",
                        title: "AI Product Manager",
                        desc: "Define and ship AI-powered products end to end"
                    },
                    {
                        icon: "bi-code-slash",
                        title: "ML Engineer (LLMs)",
                        desc: "Fine-tune, evaluate and deploy large language models at scale"
                    },
                    {
                        icon: "bi-rocket-takeoff",
                        title: "AI Startup Founder",
                        desc: "Build and launch your own AI SaaS with paying customers"
                    }
                ]

            },

            mastery: {
                badge: "🏆 Complete Package",
                title: "All-in-One AI Mastery",
                amount: "2999",
                desc: "The ultimate AI career transformation — combines Generative AI, Agentic AI, 100+ tools, and a dedicated placement roadmap in one intensive program.",

                stats: ["10,000+", "4.9 ★", "10+"],

                tools: ["Python", "GPT-4o", "Claude", "Gemini", "LangChain", "CrewAI", "AutoGen", "LlamaIndex",
                    "Pinecone", "Hugging Face", "Streamlit", "FastAPI", "LangGraph", "AWS Bedrock", "Ollama",
                    "Midjourney", "Stable Diffusion", "Runway ML", "Whisper", "ElevenLabs"
                ],

                skills: [
                    "Complete GenAI Stack Mastery",
                    "Agentic AI Systems Design",
                    "RAG & Vector DB Expertise",
                    "LLM Fine-tuning (LoRA/QLoRA)",
                    "AI Product Development & Launch",
                    "Multi-agent System Architecture",
                    "AI SaaS Monetization",
                    "Career Placement & Portfolio"
                ],

                /* ✅ CURRICULUM */
                curriculum: [{
                        title: "Phase 1 (Weeks 1–2): GenAI Foundations",
                        topics: [
                            "LLMs, Transformers & Prompting",
                            "GPT-4o, Claude, Gemini Mastery",
                            "OpenAI & Anthropic API",
                            "Function Calling & Structured Outputs",
                            "Multimodal AI Applications"
                        ]
                    },
                    {
                        title: "Phase 2 (Weeks 3-4): RAG & Data Systems",
                        topics: [
                            "RAG Pipeline Architecture",
                            "Vector Databases at Scale",
                            "Embedding Strategies & Hybrid Search",
                            "Document Processing & Chunking",
                            "RAGAS Evaluation Framework"
                        ]
                    },
                    {
                        title: "Phase 3 (Weeks 5-6): Agentic AI",
                        topics: [
                            "LangChain & LangGraph",
                            "CrewAI Multi-agent Workflows",
                            "AutoGen Conversational Agents",
                            "Tool Use, Memory & Planning",
                            "Agentic RAG Systems"
                        ]
                    },
                    {
                        title: "Phase 4 (Weeks 7-8): Fine-tuning & MLOps",
                        topics: [
                            "LoRA, QLoRA & PEFT Methods",
                            "Dataset Curation & Training",
                            "LLMOps & Observability",
                            "A/B Testing AI Models",
                            "Cloud Deployment (AWS/GCP/Azure)"
                        ]
                    },
                    {
                        title: "Phase 5 (Weeks 9-10): AI Product Development",
                        topics: [
                            "AI Product Architecture",
                            "Streamlit & FastAPI Backends",
                            "SaaS Monetization Models",
                            "100+ AI Tools Deep Dive",
                            "Capstone: Launch AI Product"
                        ]
                    },
                    {
                        title: "Phase 6 (Weeks 11-12): Career & Portfolio",
                        topics: [
                            "Portfolio Review & Optimization",
                            "GitHub, Resume & LinkedIn",
                            "Mock Interviews & Case Studies",
                            "1-on-1 Mentorship Sessions",
                            "Job Placement Support & Networking"
                        ]
                    }
                ],

                /* ✅ CAREERS */
                careers: [{
                        icon: "bi-robot",
                        title: "AI Engineer",
                        desc: "Fully qualified to build and ship AI systems across the full stack"
                    },
                    {
                        icon: "bi-check-circle",
                        title: "Placement Ready",
                        desc: "Portfolio, resume and interview prep for top AI roles globally"
                    },
                    {
                        icon: "bi-briefcase",
                        title: "AI Entrepreneur",
                        desc: "Skills to build, launch and monetize your own AI product"
                    },
                    {
                        icon: "bi-patch-check",
                        title: "Triple Certified",
                        desc: "Earn certifications across GenAI, Agentic AI and AI product development"
                    }
                ]

            }

        };

        function renderCurriculum(curriculum) {

            const container = document.getElementById("curriculumAccordion");
            container.innerHTML = "";

            curriculum.forEach((module, index) => {

                const moduleId = "module" + index;

                container.innerHTML += `
        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed"
                    data-bs-toggle="collapse"
                    data-bs-target="#${moduleId}">
                    
                    <div class="module-title">
                        ${module.title} <br>
                        <span class="module-count">${module.topics.length} topics</span>
                    </div>

                </button>
            </h2>

            <div id="${moduleId}" class="accordion-collapse collapse"
                data-bs-parent="#curriculumAccordion">

                <div class="accordion-body">
                    ${module.topics.map(t => t + "<br>").join("")}
                </div>

            </div>
        </div>`;
            });
        }

        function renderCareers(careers) {

            const container = document.querySelector(".flagship-career");
            container.innerHTML = "";

            careers.forEach(career => {
                container.innerHTML += `
        <div class="career-card">
            <div class="career-icon">
                <i class="bi ${career.icon}"></i>
            </div>
            <div>
                <h5>${career.title}</h5>
                <p>${career.desc}</p>
            </div>
        </div>`;
            });
        }
        /* ===============================
           OPEN MODAL + UPDATE CONTENT
        ================================ */
        document.querySelectorAll(".open-program").forEach(btn => {

            btn.addEventListener("click", () => {

                const key = btn.getAttribute("data-program");
                const data = programData[key];

                if (!data) return;

                // Badge
                document.querySelector(".flagship-badge").innerText = data.badge;

                // Title
                document.querySelector(".flagship-title").innerText = data.title;

                // Description
                document.querySelector(".flagship-desc").innerText = data.desc;

                // Stats
                const stats = document.querySelectorAll(".flagship-stat h3");
                stats[0].innerText = data.stats[0];
                stats[1].innerText = data.stats[1];
                stats[2].innerText = data.stats[2];

                // Tools
                const toolsContainer = document.querySelector(".flagship-tags");
                toolsContainer.innerHTML = "";
                data.tools.forEach(tool => {
                    toolsContainer.innerHTML += `<span>${tool}</span>`;
                });

                // Skills
                const skillsContainer = document.querySelector(".flagship-skills");
                skillsContainer.innerHTML = "";
                data.skills.forEach(skill => {
                    skillsContainer.innerHTML += `<div>✓ ${skill}</div>`;
                });

                // Curriculum
                renderCurriculum(data.curriculum);

                // Careers
                renderCareers(data.careers);

                // Update Enroll Button
                const enrollBtn = document.querySelector(".open-course-form");

                enrollBtn.setAttribute("data-event", data.title);
                enrollBtn.setAttribute("data-amount", data.amount);
                enrollBtn.innerHTML = `Enroll Now ↗`;

                // OPEN MODAL
                modal.classList.add("active");
            });

        });

        /* ===============================
           CLOSE MODAL
        ================================ */
        function closeFlagshipModal() {
            modal.classList.remove("active");
        }

        // Close button
        document.querySelector(".flagship-close").onclick = closeFlagshipModal;

        // Overlay click
        const overlay = document.querySelector(".flagship-overlay");
        if (overlay) {
            overlay.onclick = closeFlagshipModal;
        }

        // ESC key support 🔥
        document.addEventListener("keydown", (e) => {
            if (e.key === "Escape") closeFlagshipModal();
        });
    </script>

    <script>
        $(document).ready(function() {

            $(".events-carousel").owlCarousel({
                loop: true,
                margin: 20,
                autoplay: true,
                nav: false,
                dots: true,

                responsive: {
                    0: {
                        items: 1
                    },
                    576: {
                        items: 1
                    },
                    768: {
                        items: 2
                    },
                    992: {
                        items: 3
                    },
                    1200: {
                        items: 4
                    }
                }
            });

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

            const baseDate = new Date('2026-06-01T19:00:00');

            const now = new Date();

            let shiftCount = 0;

            // Calculate how many event slots have passed
            while (new Date(baseDate.getTime() + shiftCount * 2 * 24 * 60 * 60 * 1000) <= now) {
                shiftCount++;
            }

            document.querySelectorAll('.event-date-display').forEach((el, index) => {

                let eventDate = new Date(baseDate);

                // Shift entire schedule
                eventDate.setDate(
                    eventDate.getDate() +
                    ((index + shiftCount) * 2)
                );

                const day = eventDate.getDate();

                const suffix =
                    day % 10 === 1 && day !== 11 ? 'st' :
                    day % 10 === 2 && day !== 12 ? 'nd' :
                    day % 10 === 3 && day !== 13 ? 'rd' : 'th';

                const month = eventDate.toLocaleString('en-US', {
                    month: 'long'
                });

                el.textContent =
                    `${month} ${day}${suffix} ${eventDate.getFullYear()}`;
            });

        });
    </script>
@endsection
