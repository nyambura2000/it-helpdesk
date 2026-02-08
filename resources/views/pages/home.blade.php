@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <!-- Hero Section -->
    <section class="hero-section animate-on-scroll">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="hero-title">
                        IT Support <span class="text-gradient">Simplified</span>
                    </h1>
                    <p class="hero-subtitle">
                        Get professional IT help when you need it. Fast response, expert solutions, and 24/7 support for
                        your business needs. We're here to keep your operations running smoothly.
                    </p>
                    <div class="d-flex flex-wrap gap-3 mt-4">
                        <a href="{{ route('tickets.create') }}" class="btn btn-light btn-lg fw-semibold hover-lift">
                            <i class="bi bi-headset me-2"></i> Get Support Now
                        </a>
                        <a href="#services" class="btn btn-outline-light btn-lg hover-lift">
                            <i class="bi bi-list-check me-2"></i> Our Services
                        </a>
                    </div>
                    <div class="mt-5 d-flex align-items-center gap-4">
                        <div class="d-flex align-items-center">
                            <div class="bg-white rounded-circle p-2 me-2">
                                <i class="bi bi-check-circle-fill text-primary"></i>
                            </div>
                            <span class="text-white-75">No setup fees</span>
                        </div>
                        <div class="d-flex align-items-center">
                            <div class="bg-white rounded-circle p-2 me-2">
                                <i class="bi bi-check-circle-fill text-primary"></i>
                            </div>
                            <span class="text-white-75">24/7 Support</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 d-none d-lg-block">
                    <div class="position-relative floating">
                        <div class="glass rounded-3 p-4 shadow-lg">
                            <div class="d-flex align-items-center mb-4">
                                <div class="bg-primary rounded-circle p-3 me-3">
                                    <i class="bi bi-headset text-white fs-4"></i>
                                </div>
                                <div>
                                    <h5 class="fw-bold mb-1">Live Support Active</h5>
                                    <p class="text-muted mb-0">
                                        <span class="badge bg-success-subtle text-success">
                                            <i class="bi bi-circle-fill me-1"></i> Online
                                        </span>
                                        • 24/7 Available
                                    </p>
                                </div>
                            </div>

                            <div class="mb-4">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <small class="text-muted fw-semibold">Recent Ticket Activity</small>
                                    <a href="#" class="text-primary text-decoration-none small">View All</a>
                                </div>
                                <div class="bg-gray-100 rounded-2 p-3 mb-2">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="fw-semibold mb-1">Network Configuration</h6>
                                            <small class="text-muted">Priority: <span class="badge-high">High</span></small>
                                        </div>
                                        <span class="badge badge-resolved">Resolved</span>
                                    </div>
                                </div>
                                <div class="bg-gray-100 rounded-2 p-3">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="fw-semibold mb-1">Software Installation</h6>
                                            <small class="text-muted">Priority: <span
                                                    class="badge-medium">Medium</span></small>
                                        </div>
                                        <span class="badge badge-in_progress">In Progress</span>
                                    </div>
                                </div>
                            </div>

                            <div class="border-top pt-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-muted">Average Resolution Time</small>
                                    <span class="fw-bold text-primary">2.4 hours</span>
                                </div>
                            </div>
                        </div>

                        <!-- Floating elements -->
                        <div class="position-absolute top-0 start-0 translate-middle bg-primary rounded-circle"
                            style="width: 20px; height: 20px; opacity: 0.2;"></div>
                        <div class="position-absolute bottom-0 end-0 translate-middle bg-accent rounded-circle"
                            style="width: 30px; height: 30px; opacity: 0.15;"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section animate-on-scroll">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-3 col-6">
                    <div class="stat-card hover-lift">
                        <div class="stat-number animate-on-scroll" data-value="99.9">99.9%</div>
                        <p class="text-muted mb-0">System Uptime</p>
                        <div class="mt-3">
                            <div class="progress" style="height: 6px;">
                                <div class="progress-bar bg-primary" style="width: 99.9%"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-card hover-lift">
                        <div class="stat-number">15min</div>
                        <p class="text-muted mb-0">Avg Response Time</p>
                        <div class="mt-3">
                            <div class="progress" style="height: 6px;">
                                <div class="progress-bar bg-success" style="width: 95%"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-card hover-lift">
                        <div class="stat-number">24/7</div>
                        <p class="text-muted mb-0">Support Coverage</p>
                        <div class="mt-3">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-clock-history text-primary me-2"></i>
                                <span class="small text-muted">Round the clock</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-card hover-lift">
                        <div class="stat-number animate-on-scroll" data-value="500">500+</div>
                        <p class="text-muted mb-0">Satisfied Clients</p>
                        <div class="mt-3">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-arrow-up-right text-success me-2"></i>
                                <span class="small text-muted">+15% this month</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5 animate-on-scroll">
                <h2 class="fw-bold mb-3 display-5">Why Choose Us</h2>
                <p class="text-muted fs-5">Modern solutions crafted for your IT challenges</p>
            </div>
            <div class="row g-4">
                <div class="col-lg-4 animate-on-scroll">
                    <div class="feature-card">
                        <div class="d-flex align-items-start">
                            <div class="feature-icon me-4 px-3">
                                <i class="bi bi-lightning-charge"></i>
                            </div>
                            <div>
                                <h4 class="fw-bold mb-3">Fast Response</h4>
                                <p class="text-muted">Average response time under 15 minutes for urgent issues with our
                                    priority support system.</p>
                                <div class="mt-4">
                                    <div class="d-flex align-items-center text-primary small fw-semibold">
                                        <span>Learn more</span>
                                        <i class="bi bi-arrow-right ms-2"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 animate-on-scroll">
                    <div class="feature-card">
                        <div class="d-flex align-items-start">
                            <div class="feature-icon me-4 px-3">
                                <i class="bi bi-shield-check"></i>
                            </div>
                            <div>
                                <h4 class="fw-bold mb-3">Secure & Reliable</h4>
                                <p class="text-muted">Enterprise-grade security protocols with 99.9% uptime guarantee and
                                    regular audits.</p>
                                <div class="mt-4">
                                    <div class="d-flex align-items-center text-primary small fw-semibold">
                                        <span>Security details</span>
                                        <i class="bi bi-arrow-right ms-2"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 animate-on-scroll">
                    <div class="feature-card">
                        <div class="d-flex align-items-start">
                            <div class="feature-icon me-4 px-3">
                                <i class="bi bi-graph-up-arrow"></i>
                            </div>
                            <div>
                                <h4 class="fw-bold mb-3">Real-time Tracking</h4>
                                <p class="text-muted">Monitor your tickets with live updates, progress tracking, and instant
                                    notifications.</p>
                                <div class="mt-4">
                                    <div class="d-flex align-items-center text-primary small fw-semibold">
                                        <span>Track progress</span>
                                        <i class="bi bi-arrow-right ms-2"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Additional Feature Row -->
            <div class="row g-4 mt-2">
                <div class="col-lg-4 animate-on-scroll">
                    <div class="feature-card">
                        <div class="d-flex align-items-start">
                            <div class="feature-icon me-4 px-3">
                                <i class="bi bi-people"></i>
                            </div>
                            <div>
                                <h4 class="fw-bold mb-3">Expert Team</h4>
                                <p class="text-muted">Certified IT professionals with 10+ years of experience across various
                                    industries.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 animate-on-scroll">
                    <div class="feature-card">
                        <div class="d-flex align-items-start">
                            <div class="feature-icon me-4 px-3">
                                <i class="bi bi-pie-chart"></i>
                            </div>
                            <div>
                                <h4 class="fw-bold mb-3">Cost Effective</h4>
                                <p class="text-muted">Flexible pricing plans that scale with your business needs. No hidden
                                    fees.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 animate-on-scroll">
                    <div class="feature-card">
                        <div class="d-flex align-items-start">
                            <div class="feature-icon me-4 px-3">
                                <i class="bi bi-phone"></i>
                            </div>
                            <div>
                                <h4 class="fw-bold mb-3">Mobile Ready</h4>
                                <p class="text-muted">Access support, track tickets, and get updates on the go with our
                                    mobile app.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="py-5">
        <div class="container">
            <div class="text-center mb-5 animate-on-scroll">
                <h2 class="fw-bold mb-3 display-5">Our Services</h2>
                <p class="text-muted fs-5">Comprehensive IT solutions tailored for your business</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4 animate-on-scroll">
                    <div class="service-card">
                        <div class="service-icon mb-4">
                            <i class="bi bi-pc-display-horizontal"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Desktop Support</h4>
                        <p class="text-muted mb-4">Hardware troubleshooting, software installation, system maintenance, and
                            user support for all desktop environments.</p>
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="bi bi-check-circle text-primary me-2"></i> Hardware diagnostics</li>
                            <li class="mb-2"><i class="bi bi-check-circle text-primary me-2"></i> Software installation</li>
                            <li class="mb-2"><i class="bi bi-check-circle text-primary me-2"></i> System optimization</li>
                        </ul>
                        <a href="#" class="btn btn-outline-primary mt-3">Learn More</a>
                    </div>
                </div>
                <div class="col-md-4 animate-on-scroll">
                    <div class="service-card">
                        <div class="service-icon mb-4">
                            <i class="bi bi-shield-lock"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Security Solutions</h4>
                        <p class="text-muted mb-4">Protection against threats with continuous monitoring, security audits,
                            and compliance management.</p>
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="bi bi-check-circle text-primary me-2"></i> Threat monitoring</li>
                            <li class="mb-2"><i class="bi bi-check-circle text-primary me-2"></i> Security audits</li>
                            <li class="mb-2"><i class="bi bi-check-circle text-primary me-2"></i> Compliance checks</li>
                        </ul>
                        <a href="#" class="btn btn-outline-primary mt-3">Learn More</a>
                    </div>
                </div>
                <div class="col-md-4 animate-on-scroll">
                    <div class="service-card">
                        <div class="service-icon mb-4">
                            <i class="bi bi-cloud-arrow-up"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Cloud Services</h4>
                        <p class="text-muted mb-4">Migration, management, and optimization of cloud infrastructure across
                            multiple platforms.</p>
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="bi bi-check-circle text-primary me-2"></i> Cloud migration</li>
                            <li class="mb-2"><i class="bi bi-check-circle text-primary me-2"></i> Infrastructure management
                            </li>
                            <li class="mb-2"><i class="bi bi-check-circle text-primary me-2"></i> Cost optimization</li>
                        </ul>
                        <a href="#" class="btn btn-outline-primary mt-3">Learn More</a>
                    </div>
                </div>
            </div>

            <!-- Additional Services -->
            <div class="row g-4 mt-2">
                <div class="col-md-4 animate-on-scroll">
                    <div class="service-card">
                        <div class="service-icon mb-4">
                            <i class="bi bi-wifi"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Network Support</h4>
                        <p class="text-muted mb-4">Complete network setup, maintenance, and troubleshooting for wired and
                            wireless environments.</p>
                        <a href="#" class="btn btn-outline-primary mt-3">Learn More</a>
                    </div>
                </div>
                <div class="col-md-4 animate-on-scroll">
                    <div class="service-card">
                        <div class="service-icon mb-4">
                            <i class="bi bi-database"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Data Management</h4>
                        <p class="text-muted mb-4">Backup solutions, data recovery, and database management to protect your
                            critical information.</p>
                        <a href="#" class="btn btn-outline-primary mt-3">Learn More</a>
                    </div>
                </div>
                <div class="col-md-4 animate-on-scroll">
                    <div class="service-card">
                        <div class="service-icon mb-4">
                            <i class="bi bi-phone"></i>
                        </div>
                        <h4 class="fw-bold mb-3">Mobile Support</h4>
                        <p class="text-muted mb-4">Device management, app support, and mobile security for your workforce on
                            the go.</p>
                        <a href="#" class="btn btn-outline-primary mt-3">Learn More</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-5 bg-primary text-white">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8 animate-on-scroll">
                    <h2 class="fw-bold display-6 mb-3">Ready to Streamline Your IT Support?</h2>
                    <p class="fs-5 opacity-90">Join 500+ businesses who trust us with their IT infrastructure.</p>
                </div>
                <div class="col-lg-4 text-lg-end animate-on-scroll">
                    @auth
                        <a href="{{ route('tickets.create') }}" class="btn btn-light btn-lg fw-semibold hover-lift">
                            <i class="bi bi-plus-circle me-2"></i> Create Ticket
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="btn btn-light btn-lg fw-semibold hover-lift me-3">
                            Get Started Free
                        </a>
                        <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg hover-lift">
                            Sign In
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        // Animate numbers on scroll
        document.addEventListener('DOMContentLoaded', function () {
            const animateNumbers = (entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const numberElement = entry.target;
                        const finalValue = parseFloat(numberElement.getAttribute('data-value'));
                        const suffix = numberElement.textContent.includes('%') ? '%' : '';
                        const duration = 2000; // 2 seconds
                        const startValue = 0;
                        const increment = finalValue / (duration / 16); // 60fps
                        let current = startValue;

                        const timer = setInterval(() => {
                            current += increment;
                            if (current >= finalValue) {
                                current = finalValue;
                                clearInterval(timer);
                            }
                            numberElement.textContent = suffix === '%' ?
                                current.toFixed(1) + suffix :
                                Math.floor(current) + suffix;
                        }, 16);

                        observer.unobserve(numberElement);
                    }
                });
            };

            const observer = new IntersectionObserver(animateNumbers, {
                threshold: 0.5
            });

            document.querySelectorAll('.stat-number[data-value]').forEach(el => {
                observer.observe(el);
            });
        });
    </script>
@endpush