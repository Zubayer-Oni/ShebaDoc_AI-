
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sheba Doc | Modern Healthcare, Made Accessible</title>

    <meta name="description"
          content="Connect with doctors, book appointments and explore AI-assisted preliminary health insights with Sheba Doc.">

    <link rel="stylesheet" href="{{ asset('css/shebadoc.css') }}">
    <script src="{{ asset('js/shebadoc.js') }}" defer></script>
</head>
<body>

    <!-- Navigation -->
    <header class="site-header">
        <nav class="navbar container">

            <a href="{{ route('home') }}" class="brand">
                <span class="brand-icon">+</span>
                <span>Sheba<span class="brand-highlight">Doc</span></span>
            </a>

            <button class="menu-toggle"
                    id="menuToggle"
                    aria-label="Toggle navigation"
                    aria-expanded="false"
                    aria-controls="navLinks">
                ☰
            </button>

            <div class="nav-links" id="navLinks">
                <a href="#home">Home</a>
                <a href="#services">Services</a>
                <a href="{{ route('doctors.index') }}">Find Doctors</a>
                <a href="#specialties">Specialties</a>
                <a href="#how-it-works">How It Works</a>
            </div>

            <div class="nav-actions">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-outline">
                        Dashboard
                    </a>

                    <a href="{{ route('doctors.index') }}" class="btn btn-primary">
                        Find Doctors ↗
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline">
                        Log In
                    </a>

                    <a href="{{ route('register') }}" class="btn btn-primary">
                        Get Started ↗
                    </a>
                @endauth
            </div>

        </nav>
    </header>

    <main>

        <!-- Hero Section -->
        <section class="hero section-padding" id="home">
            <div class="container hero-grid">

                <div class="hero-content">

                    <div class="eyebrow">
                        <span class="status-dot"></span>
                        YOUR HEALTH, OUR PRIORITY
                    </div>

                    <h1>
                        Better healthcare,
                        <span>wherever you are.</span>
                    </h1>

                    <p class="hero-description">
                        Connect with trusted doctors, book consultations,
                        and explore AI-assisted preliminary health insights
                        from one convenient platform.
                    </p>

                    <div class="hero-actions">

                        <a href="{{ route('doctors.index') }}"
                           class="btn btn-primary btn-large">
                            Find a Doctor <span>↗</span>
                        </a>

                        @guest
                            <a href="{{ route('register') }}"
                               class="btn btn-light btn-large">
                                Get Started →
                            </a>
                        @else
                            <a href="{{ route('dashboard') }}"
                               class="btn btn-light btn-large">
                                My Dashboard →
                            </a>
                        @endguest

                    </div>

                    <div class="trust-row">
                        <div class="trust-icon">✓</div>
                        <div>
                            <strong>Healthcare made simpler</strong>
                            <p>Convenient access to digital healthcare.</p>
                        </div>
                    </div>

                </div>

                <!-- Hero Visual -->
                <div class="hero-visual">

                    <div class="decor decor-one"></div>
                    <div class="decor decor-two"></div>

                    <div class="visual-label">
                        <span class="status-dot"></span>
                        YOUR DIGITAL HEALTH COMPANION
                    </div>

                    <div class="health-card main-health-card">

                        <div class="health-card-top">
                            <div>
                                <span class="small-label">WELCOME TO</span>
                                <h3>Sheba Doc</h3>
                            </div>

                            <div class="health-symbol">✚</div>
                        </div>

                        <div class="health-illustration">
                            <div class="illustration-circle">
                                <span class="illustration-cross">+</span>
                                <span class="illustration-heart">♡</span>
                            </div>
                        </div>

                        <div class="health-card-bottom">
                            <div>
                                <strong>Your health journey</strong>
                                <p>Starts with a simple step.</p>
                            </div>

                            <span class="round-arrow">↗</span>
                        </div>

                    </div>

                    <div class="floating-card ai-card">
                        <div class="floating-icon">✧</div>
                        <div>
                            <strong>AI Symptom Assistant</strong>
                            <p>Preliminary health insights</p>
                        </div>
                    </div>

                    <a href="{{ route('doctors.index') }}"
                       class="floating-card doctor-card">
                        <div class="doctor-avatar">Dr</div>
                        <div>
                            <strong>Find your doctor</strong>
                            <p>Explore medical specialties</p>
                        </div>
                        <span class="mini-check">✓</span>
                    </a>

                    <div class="visual-caption">
                        <span>✦</span>
                        Care that fits your life.
                    </div>

                </div>
            </div>
        </section>

        <!-- Benefits -->
        <section class="benefits">
            <div class="container benefits-grid">

                <div class="benefit-item">
                    <div class="benefit-icon">♡</div>
                    <div>
                        <h3>Patient First</h3>
                        <p>Designed around your needs</p>
                    </div>
                </div>

                <div class="benefit-item">
                    <div class="benefit-icon">✚</div>
                    <div>
                        <h3>Doctor Access</h3>
                        <p>Discover suitable specialists</p>
                    </div>
                </div>

                <div class="benefit-item">
                    <div class="benefit-icon">✧</div>
                    <div>
                        <h3>AI-Assisted Insights</h3>
                        <p>Understand reported symptoms</p>
                    </div>
                </div>

                <div class="benefit-item">
                    <div class="benefit-icon">⌘</div>
                    <div>
                        <h3>Easy Booking</h3>
                        <p>Manage appointments online</p>
                    </div>
                </div>

            </div>
        </section>

        <!-- Services -->
        <section class="section-padding" id="services">
            <div class="container">

                <div class="section-heading">
                    <span class="section-kicker">WHAT WE OFFER</span>
                    <h2>Healthcare that works <span>for you.</span></h2>
                    <p>
                        Explore convenient digital healthcare services
                        designed to make your next step easier.
                    </p>
                </div>

                <div class="service-grid">

                    <article class="service-card">
                        <div class="service-icon teal-icon">✚</div>
                        <span class="card-number">01 / CONSULTATION</span>

                        <h3>Find a Doctor</h3>

                        <p>
                            Explore doctor profiles and medical specialties
                            to find a suitable healthcare professional.
                        </p>

                        <a href="{{ route('doctors.index') }}" class="text-link">
                            Explore doctors <span>→</span>
                        </a>
                    </article>

                    <article class="service-card featured-service">
                        <div class="service-icon lavender-icon">✧</div>
                        <span class="card-number">02 / AI ASSISTANCE</span>

                        <h3>Symptom Insights</h3>

                        <p>
                            Submit your symptoms to explore preliminary
                            health information and possible next steps.
                        </p>

                        @auth
                            <a href="{{ route('ai.index') }}" class="text-link">
                                Open AI Triage <span>→</span>
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="text-link">
                                Get started <span>→</span>
                            </a>
                        @endauth

                        <span class="featured-badge">AI-ASSISTED</span>
                    </article>

                    <article class="service-card">
                        <div class="service-icon peach-icon">▦</div>
                        <span class="card-number">03 / APPOINTMENTS</span>

                        <h3>Book an Appointment</h3>

                        <p>
                            Find available consultation options and
                            keep your healthcare appointments organized.
                        </p>

                        @auth
                            <a href="{{ route('appointments.create') }}"
                               class="text-link">
                                Book a visit <span>→</span>
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="text-link">
                                Log in to book <span>→</span>
                            </a>
                        @endauth
                    </article>

                </div>
            </div>
        </section>

        <!-- AI Feature -->
        <section class="ai-section section-padding">
            <div class="container ai-grid">

                <div class="ai-visual">

                    <div class="ai-window">

                        <div class="window-top">
                            <span class="window-dots">● ● ●</span>
                            <span>Sheba Doc AI</span>
                            <span class="ai-status">Concept</span>
                        </div>

                        <div class="ai-window-body">
                            <div class="ai-large-icon">✧</div>

                            <span class="section-kicker">
                                AI-ASSISTED HEALTHCARE
                            </span>

                            <h3>Start with your symptoms.</h3>

                            <p>
                                Share what you are experiencing to explore
                                preliminary information and appropriate
                                next steps.
                            </p>

                            <div class="example-symptom">
                                <span>Example symptom</span>
                                <strong>Headache and fatigue</strong>
                            </div>

                            <div class="example-result">
                                <span class="result-dot"></span>
                                Preliminary information only
                            </div>
                        </div>

                    </div>

                    <div class="ai-orbit orbit-one"></div>
                    <div class="ai-orbit orbit-two"></div>

                </div>

                <div class="ai-content">

                    <span class="section-kicker">
                        SMARTER HEALTH JOURNEYS
                    </span>

                    <h2>
                        Technology that supports
                        <span>better decisions.</span>
                    </h2>

                    <p>
                        Sheba Doc aims to make healthcare navigation easier
                        by combining digital access to doctors with
                        AI-assisted preliminary symptom insights.
                    </p>

                    <ul class="check-list">
                        <li><span>✓</span> Structured symptom reporting</li>
                        <li><span>✓</span> Preliminary health information</li>
                        <li><span>✓</span> Guidance toward appropriate care</li>
                    </ul>

                    <a href="{{ route('doctors.index') }}" class="btn btn-primary">
                        Explore Doctors <span>↗</span>
                    </a>

                    <p class="medical-note">
                        AI-generated information is not a medical diagnosis
                        and does not replace professional medical advice.
                    </p>

                </div>
            </div>
        </section>

        <!-- Specialties -->
        <section class="section-padding specialties-section" id="specialties">
            <div class="container">

                <div class="section-heading">
                    <span class="section-kicker">EXPLORE SPECIALTIES</span>
                    <h2>Care for every <span>stage of life.</span></h2>
                    <p>
                        Select a specialty to explore doctors available
                        in the Sheba Doc directory.
                    </p>
                </div>

                <div class="specialty-grid">

                    <a href="{{ route('doctors.index', ['specialty' => 'Cardiology']) }}"
                       class="specialty-card">
                        <span class="specialty-icon">♡</span>
                        <h3>Cardiology</h3>
                        <p>Heart health</p>
                    </a>

                    <a href="{{ route('doctors.index', ['specialty' => 'General Medicine']) }}"
                       class="specialty-card">
                        <span class="specialty-icon">✚</span>
                        <h3>General Medicine</h3>
                        <p>Everyday health</p>
                    </a>

                    <a href="{{ route('doctors.index', ['specialty' => 'Dermatology']) }}"
                       class="specialty-card">
                        <span class="specialty-icon">☼</span>
                        <h3>Dermatology</h3>
                        <p>Skin health</p>
                    </a>

                    <a href="{{ route('doctors.index', ['specialty' => 'Neurology']) }}"
                       class="specialty-card">
                        <span class="specialty-icon">⌁</span>
                        <h3>Neurology</h3>
                        <p>Brain and nerves</p>
                    </a>

                </div>

                <p class="section-footnote">
                    Doctor information is currently for demonstration
                    and development purposes.
                </p>

                <div class="section-heading">
                    <a href="{{ route('doctors.index') }}"
                       class="btn btn-primary">
                        View All Doctors <span>→</span>
                    </a>
                </div>

            </div>
        </section>

        <!-- How It Works -->
        <section class="section-padding" id="how-it-works">
            <div class="container">

                <div class="section-heading">
                    <span class="section-kicker">SIMPLE BY DESIGN</span>
                    <h2>Your healthcare journey, <span>step by step.</span></h2>
                    <p>
                        A simple workflow for accessing healthcare
                        through Sheba Doc.
                    </p>
                </div>

                <div class="steps-grid">

                    <article class="step-card">
                        <span class="step-number">01</span>
                        <div class="step-icon">♙</div>
                        <h3>Create an Account</h3>
                        <p>
                            Register to start your personal healthcare journey.
                        </p>
                        <a href="{{ route('register') }}" class="text-link">
                            Register now →
                        </a>
                    </article>

                    <article class="step-card">
                        <span class="step-number">02</span>
                        <div class="step-icon">⌕</div>
                        <h3>Explore Your Options</h3>
                        <p>
                            Discover doctors and available medical specialties.
                        </p>
                        <a href="{{ route('doctors.index') }}" class="text-link">
                            Find doctors →
                        </a>
                    </article>

                    <article class="step-card">
                        <span class="step-number">03</span>
                        <div class="step-icon">▦</div>
                        <h3>Plan Your Next Step</h3>
                        <p>
                            Explore appointments and seek appropriate
                            professional care.
                        </p>

                        @auth
                            <a href="{{ route('appointments.create') }}"
                               class="text-link">
                                Book appointment →
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="text-link">
                                Log in to continue →
                            </a>
                        @endauth
                    </article>

                </div>
            </div>
        </section>

        <!-- CTA -->
        <section class="cta-section">
            <div class="container">

                <div class="cta-box">

                    <div class="cta-content">
                        <span class="cta-kicker">
                            YOUR HEALTH JOURNEY STARTS HERE
                        </span>

                        <h2>
                            Take a simpler step toward better healthcare.
                        </h2>

                        <p>
                            Create your account and explore what Sheba Doc
                            is designed to offer.
                        </p>

                        @guest
                            <a href="{{ route('register') }}"
                               class="btn btn-white btn-large">
                                Create Your Account <span>↗</span>
                            </a>
                        @else
                            <a href="{{ route('dashboard') }}"
                               class="btn btn-white btn-large">
                                Go to Dashboard <span>↗</span>
                            </a>
                        @endguest
                    </div>

                    <div class="cta-decoration">
                        <div class="cta-circle">
                            <span>+</span>
                        </div>
                    </div>

                </div>
            </div>
        </section>

    </main>

    <!-- Footer -->
    <footer class="site-footer">
        <div class="container footer-grid">

            <div class="footer-about">
                <a href="{{ route('home') }}" class="brand footer-brand">
                    <span class="brand-icon">+</span>
                    <span>Sheba<span class="brand-highlight">Doc</span></span>
                </a>

                <p>
                    Digital healthcare access with a patient-first approach
                    and AI-assisted preliminary health insights.
                </p>
            </div>

            <div class="footer-column">
                <h3>Explore</h3>
                <a href="#home">Home</a>
                <a href="#services">Services</a>
                <a href="{{ route('doctors.index') }}">Find Doctors</a>
                <a href="#specialties">Specialties</a>
                <a href="#how-it-works">How It Works</a>
            </div>

            <div class="footer-column">
                <h3>Your Account</h3>

                @auth
                    <a href="{{ route('dashboard') }}">Dashboard</a>
                    <a href="{{ route('profile.edit') }}">My Profile</a>
                    <a href="{{ route('appointments.index') }}">My Appointments</a>
                @else
                    <a href="{{ route('login') }}">Log In</a>
                    <a href="{{ route('register') }}">Create Account</a>
                @endauth
            </div>

            <div class="footer-column">
                <h3>Our Approach</h3>
                <a href="#services">Digital Healthcare</a>
                <a href="#services">AI-Assisted Insights</a>
                <a href="#how-it-works">Patient First</a>
                <a href="{{ route('doctors.index') }}">Doctor Directory</a>
            </div>

        </div>

        <div class="container footer-bottom">
            <p>© {{ date('Y') }} Sheba Doc. All rights reserved.</p>
            <p>Built with care for a healthier tomorrow.</p>
        </div>

        <div class="container footer-disclaimer">
            Sheba Doc's AI-assisted features are intended to support
            healthcare navigation, not to diagnose conditions or replace
            qualified healthcare professionals.
        </div>
    </footer>

</body>
</html>
