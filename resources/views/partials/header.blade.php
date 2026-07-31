    <!-- Navbar -->
    <nav class="navbar" id="navbar">
        <div class="container navbar-content">
            <a href="/" class="logo">
                <img src="{{ asset('Assets/Images/logo-3.png') }}" style="max-width: 150px;" alt="">
            </a>
            <div class="nav-links" id="navLinks">
                <a href="{{ url('/') }}">Home</a>
                <a href="{{ url('/agentic-ai') }}">AI Courses</a>
                {{-- <a href="{{ url('/form') }}">Register</a> --}}
            </div>
            <button class="nav-btn btn btn-gradiant btn-md glow-box" onclick="openModal()">
                Join Now
            </button>

            <button class="mobile-menu-btn " id="mobileMenuBtn">
                <span class="menu-icon"></span>
            </button>
        </div>
    </nav>

    <!-- Mobile Menu -->
    <div class="mobile-menu" id="mobileMenu">
        <div class="mob-menu-main">
            <div class="mob-menu">
                <a href="{{ url('/') }}">Home</a>
                <a href="{{ url('/agentic-ai') }}">AI Courses</a>
                {{-- <a href="#register">Register</a> --}}
            </div>
            <div class="hero-buttons">
                <a href="#register">
                    <button class="btn btn-gradiant btn-md glow-box" onclick="openModal()">
                        Join Now
                    </button>
                </a>
            </div>
            <div class="mobile-menu-close">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    stroke="hsl(210, 40%, 98%)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                    aria-label="Close">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>

            </div>
        </div>
    </div>
