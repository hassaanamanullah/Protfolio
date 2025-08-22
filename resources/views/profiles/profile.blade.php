<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/profolio.css') }}">
    <title>Muhammad Hassaan - Portfolio</title>
</head>

<body>
    <canvas id="particles"></canvas>
    <!-- Navbar -->
    <nav>
        <div class="logo">
            <img src="{{ asset('assets/img/logo.png') }}" alt="" width="55">
        </div>

        <ul class="nav-links" id="navLinks">
            <li><a href="#">Home</a></li>
            <li><a href="#about">About</a></li>
            <li><a href="#services"> Services</a></li>
            <li><a href="#contactus">Contact Us</a></li>
        </ul>

        <div class="contact-wrap" id="contactWrap">
            <!-- Button (visible) -->
            <button class="contact-btn" id="contactBtn" aria-haspopup="true" aria-expanded="false"
                aria-controls="resumeMenu">
                <!-- icon (download/contact) -->
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" style="width:18px;height:18px;">
                    <path d="M12 3v12" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M8 7l4-4 4 4" stroke="#fff" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" />
                    <path d="M21 21H3" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                Resume
            </button>

            <!-- Hidden menu -->
            <div class="resume-menu" id="resumeMenu" role="menu" aria-hidden="true">
                <!-- View resume: opens in new tab -->
                <a id="viewResume" class="resume-item" role="menuitem" href="{{ asset('assets/img/Resume.pdf') }}"
                    target="_blank" rel="noopener noreferrer">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" style="width:18px;height:18px;">
                        <path d="M15 3H9a2 2 0 0 0-2 2v14l4-2 4 2V5a2 2 0 0 0-2-2z" stroke="#aef6ff" stroke-width="1.6"
                            stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    View
                </a>

                <!-- Download resume: triggers programmatic download (fetch -> blob) -->
                <button id="downloadResume" class="resume-item" role="menuitem">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" style="width:18px;height:18px;">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" stroke="#aef6ff" stroke-width="1.6"
                            stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M7 10l5 5 5-5" stroke="#aef6ff" stroke-width="1.6" stroke-linecap="round"
                            stroke-linejoin="round" />
                        <path d="M12 15V3" stroke="#aef6ff" stroke-width="1.6" stroke-linecap="round"
                            stroke-linejoin="round" />
                    </svg>
                    Download
                </button>
            </div>
        </div>

        <div class="menu-toggle" id="menuToggle">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-text">
            <h1>Muhammad Hassaan</h1>
            <h2>Web Developer</h2>
            <p>I build high-performance, fully responsive websites using Bootstrap, React, and Tailwind CSS.
                I also deliver robust, scalable backend solutions with PHP Laravel to create production-ready digital
                experiences.!</p>
            <button
                onclick="window.open('https://wa.me/923177833676?text=Hello%20Muhammad%20Hassaan,%20I%20came%20across%20your%20portfolio%20and%20I%20want%20to%20discuss%20a%20project%20with%20you.', '_blank')">
                Get In Touch
            </button>
        </div>
        <div class="hero-img">
            <img src="{{ asset('assets/img/profile.png') }}" alt="Muhammad Hassaan Profile">
        </div>
    </section>

    <!-- About Section -->
    <section class="about" id="about">
        <div class="about-container">
            <div class="section-title">
                <h2>About Me</h2>
                <p>Passionate web developer with expertise in modern technologies and frameworks</p>
            </div>
            <div class="about-content">
                <div class="about-text">
                    <h3>Crafting Digital Experiences</h3>
                    <p>
                        I'm a dedicated web developer with a passion for creating beautiful, functional, and
                        user-friendly websites.
                        With expertise in both frontend and backend technologies, I deliver complete web solutions that
                        drive results.
                    </p>
                    <p>
                        My journey in web development started with curiosity and has evolved into a career focused on
                        continuous learning and staying updated with the latest industry trends and best practices.
                    </p>
                </div>
                <div class="about_centeral"></div>
                <div class="skills-grid">
                    <div class="skill-item">
                        <h4>Frontend</h4>
                        <p>React, Bootstrap, Tailwind CSS</p>
                    </div>
                    <div class="skill-item">
                        <h4>Backend</h4>
                        <p>PHP, Laravel, MySQL</p>
                    </div>
                    <div class="skill-item">
                        <h4>Tools</h4>
                        <p>Git, VS Code, Figma</p>
                    </div>
                    <div class="skill-item">
                        <h4>Design</h4>
                        <p>UI/UX, Responsive Design</p>
                    </div>
                </div>
            </div>
        </div>
        <!-- States -->
        <div class="about-stats">
            <div class="stats-grid">
                <div class="stat-item_diff">
                    <span class="stat-number">50+</span>
                    <span class="stat-label">Projects Completed</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">3+</span>
                    <span class="stat-label">Years Experience</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">30+</span>
                    <span class="stat-label">Happy Clients</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">247</span>
                    <span class="stat-label">Support Available</span>
                </div>
            </div>
        </div>

        <!-- Services -->
        <section class="services-section" id="services">
            <div class="network-bg" id="networkBg"></div>

            <div class="services-container">
                <div class="services-header">
                    <h2>My Services</h2>
                    <p>Delivering comprehensive web solutions from concept to deployment, specializing in modern
                        technologies and scalable architectures</p>
                </div>

                <div class="services-grid">
                    <div class="service-card" data-service="frontend">
                        <div class="service-icon">
                            <svg viewBox="0 0 24 24" fill="currentColor">
                                <path
                                    d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2zm0 4.07L10.32 9.5l-3.71.54 2.68 2.61-.63 3.69L12 14.86l3.34 1.76-.63-3.69 2.68-2.61-3.71-.54L12 6.07z" />
                            </svg>
                        </div>
                        <div class="service-content">
                            <h3>Frontend Development</h3>
                            <p>Creating stunning, responsive user interfaces with modern frameworks and cutting-edge
                                design
                                principles.</p>
                            <ul class="service-features">
                                <li>React & Tailwind Applications</li>
                                <li>Responsive Web Design</li>
                                <li>Interactive UI Components</li>
                                <li>Performance Optimization</li>
                                <li>Cross-browser Compatibility</li>
                            </ul>
                        </div>
                    </div>

                    <div class="service-card" data-service="backend">
                        <div class="service-icon">
                            <svg viewBox="0 0 24 24" fill="currentColor">
                                <path
                                    d="M4 6H2v14c0 1.1.9 2 2 2h14v-2H4V6zm16-4H8c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2zm-8 12.5v-9l6 4.5-6 4.5z" />
                            </svg>
                        </div>
                        <div class="service-content">
                            <h3>Backend Development</h3>
                            <p>Building robust server-side solutions with secure APIs and scalable database
                                architectures.
                            </p>
                            <ul class="service-features">
                                <li>PHP Laravel Framework</li>
                                <li>RESTful API Development</li>
                                <li>Database Design & Optimization</li>
                                <li>Authentication & Security</li>
                                <li>Third-party Integrations</li>
                            </ul>
                        </div>
                    </div>

                    <div class="service-card" data-service="fullstack">
                        <div class="service-icon">
                            <svg viewBox="0 0 24 24" fill="currentColor">
                                <path
                                    d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm-5 14H4v-4h11v4zm0-5H4V9h11v4zm5 5h-4V9h4v9z" />
                            </svg>
                        </div>
                        <div class="service-content">
                            <h3>Full-Stack Solutions</h3>
                            <p>Complete web applications from database to user interface, delivering end-to-end digital
                                experiences.</p>
                            <ul class="service-features">
                                <li>LAMP/LEMP Stack Development</li>
                                <li>E-commerce Platforms</li>
                                <li>Content Management Systems</li>
                                <li>Progressive Web Apps</li>
                                <li>Cloud Deployment</li>
                            </ul>
                        </div>
                    </div>

                    <div class="service-card" data-service="mobile">
                        <div class="service-icon">
                            <svg viewBox="0 0 24 24" fill="currentColor">
                                <path
                                    d="M17 1H7c-1.1 0-2 .9-2 2v18c0 1.1.9 2 2 2h10c1.1 0 2-.9 2-2V3c0-1.1-.9-2-2-2zM7 4V3h10v1H7zm0 14V6h10v12H7zm0 3v-1h10v1H7z" />
                            </svg>
                        </div>
                        <div class="service-content">
                            <h3>Mobile-First Design</h3>
                            <p>Responsive websites optimized for mobile devices with touch-friendly interfaces and fast
                                loading times.</p>
                            <ul class="service-features">
                                <li>Mobile-First Approach</li>
                                <li>Touch-Optimized Interfaces</li>
                                <li>Progressive Enhancement</li>
                                <li>Offline Functionality</li>
                                <li>App-like Experience</li>
                            </ul>
                        </div>
                    </div>

                    <div class="service-card" data-service="ecommerce">
                        <div class="service-icon">
                            <svg viewBox="0 0 24 24" fill="currentColor">
                                <path
                                    d="M7 18c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zM1 2v2h2l3.6 7.59-1.35 2.45c-.16.28-.25.61-.25.96 0 1.1.9 2 2 2h12v-2H7.42c-.14 0-.25-.11-.25-.25l.03-.12L8.1 13h7.45c.75 0 1.41-.41 1.75-1.03L21.7 4H5.21l-.94-2H1zm16 16c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2z" />
                            </svg>
                        </div>
                        <div class="service-content">
                            <h3>E-Commerce Development</h3>
                            <p>Custom online stores with secure payment processing, inventory management, and conversion
                                optimization.</p>
                            <ul class="service-features">
                                <li>Custom Shopping Carts</li>
                                <li>Payment Gateway Integration</li>
                                <li>Inventory Management</li>
                                <li>Order Tracking Systems</li>
                            </ul>
                        </div>
                    </div>

                    <div class="service-card" data-service="consulting">
                        <div class="service-icon">
                            <svg viewBox="0 0 24 24" fill="currentColor">
                                <path
                                    d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z" />
                            </svg>
                        </div>
                        <div class="service-content">
                            <h3>Technical Consulting</h3>
                            <p>Strategic guidance on technology choices, architecture planning, and project optimization
                                for
                                maximum ROI.</p>
                            <ul class="service-features">
                                <li>Technology Stack Planning</li>
                                <li>Performance Audits</li>
                                <li>Code Reviews</li>
                                <li>Scalability Planning</li>
                                <li>Best Practices Implementation</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </section>

    <!-- Contact Section -->

    <section class="contact-section" id="contactus">
        <div class="network-bg" id="networkBg"></div>

        <div class="contact-container">
            <div class="contact-header">
                <h2>Contact Me</h2>
                <p>Let's collaborate and bring your digital vision to life. I'm always excited to work on innovative
                    projects and help businesses grow through technology.</p>
            </div>

            <div class="contact-content">
                <!-- Contact Information -->
                <div class="contact-info">
                    <h3>Let's Start a Conversation</h3>
                    <p>Ready to discuss your project? Whether you need a complete web solution, want to modernize your
                        existing platform, or require technical consultation, I'm here to help transform your ideas into
                        reality.</p>

                    <div class="contact-methods">
                        <a href="mailto:hassanamanullah171@email.com" class="contact-item">
                            <div class="contact-icon">
                                <svg viewBox="0 0 24 24" fill="currentColor">
                                    <path
                                        d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z" />
                                </svg>
                            </div>
                            <div class="contact-details">
                                <h4>Email Address</h4>
                                <span>hassanamanullah171@gmail.com</span>
                            </div>
                        </a>

                        <a href="tel:+923001234567" class="contact-item">
                            <div class="contact-icon">
                                <svg viewBox="0 0 24 24" fill="currentColor">
                                    <path
                                        d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z" />
                                </svg>
                            </div>
                            <div class="contact-details">
                                <h4>Phone Number</h4>
                                <span>+92 317-7833676</span>
                            </div>
                        </a>

                        <div class="contact-item">
                            <div class="contact-icon">
                                <svg viewBox="0 0 24 24" fill="currentColor">
                                    <path
                                        d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z" />
                                </svg>
                            </div>
                            <div class="contact-details">
                                <h4>Location</h4>
                                <span>Faisalabad, Punjab, Pakistan</span>
                            </div>
                        </div>

                        <div class="contact-item">
                            <div class="contact-icon">
                                <svg viewBox="0 0 24 24" fill="currentColor">
                                    <path
                                        d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z" />
                                </svg>
                            </div>
                            <div class="contact-details">
                                <h4>Response Time</h4>
                                <span>Within 17 hours</span>
                            </div>
                        </div>
                    </div>

                    <!-- Social Links -->
                    <div class="social-links">
                        <a href="https://www.linkedin.com/in/muhammad-hassaan-459910329/" class="social-link"
                            title="LinkedIn">
                            <svg viewBox="0 0 24 24" fill="currentColor">
                                <path
                                    d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z" />
                            </svg>
                        </a>
                        <a href="https://github.com/hassaanamanullah" class="social-link" title="GitHub">
                            <svg viewBox="0 0 24 24" fill="currentColor">
                                <path
                                    d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z" />
                            </svg>
                        </a>
                        <a href="https://x.com/MHassaan_1" class="social-link" title="Twitter">
                            <svg viewBox="0 0 24 24" fill="currentColor">
                                <path
                                    d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z" />
                            </svg>
                        </a>
                        <a href="https://www.facebook.com/profile.php?id=100068706571914" class="social-link"
                            title="Facebook">
                            <svg viewBox="0 0 24 24" fill="currentColor">
                                <path d="M22.675 0H1.325C.593 0 0 .593 0 1.326v21.348C0 23.407.593 24
                                 1.325 24h11.49v-9.294H9.692V11.01h3.123V8.413c0-3.1 1.894-4.788
                                 4.659-4.788 1.325 0 2.463.099 2.794.143v3.24l-1.918.001c-1.504
                                 0-1.796.715-1.796 1.764v2.314h3.587l-.467 3.696h-3.12V24h6.116C23.407
                                 24 24 23.407 24 22.674V1.326C24 .593 23.407 0 22.675 0z" />
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="contact-form-container">
                    <form class="contact-form" id="contactForm">
                        <h3>Send Me a Message</h3>
                        <div id="messageContainer"></div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="firstName">First Name *</label>
                                <input type="text" id="firstName" name="firstName" required>
                            </div>
                            <div class="form-group">
                                <label for="lastName">Last Name *</label>
                                <input type="text" id="lastName" name="lastName" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="email">Email Address *</label>
                                <input type="email" id="email" name="email" placeholder="Enter your email"
                                    required>
                            </div>
                            <div class="form-group">
                                <label for="phone">Phone Number (optional*)</label>
                                <input type="tel" id="phone" name="phone" placeholder="if you want...">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="subject">Subject *</label>
                            <input type="text" id="subject" name="subject" required>
                        </div>

                        <div class="form-group">
                            <label for="message">Message *</label>
                            <textarea id="message" name="message"
                                placeholder="Tell me about your project, requirements, timeline, and budget..." required></textarea>
                        </div>

                        <button type="submit" class="submit-btn">
                            <span>Send Message</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
    <footer class="footer-container">
        <div class="network-bg" id="footerNetworkBg"></div>
        <!-- Footer Bottom -->
        <div class="footer-bottom">
            <div class="footer-logo">
                <div class="footer-logo-icon">M</div>
                <span class="footer-logo-text">Muhammad Hassaan</span>
            </div>

            <div class="footer-copyright">
                <span>&copy; 2025 Muhammad Hassaan. All rights reserved.</span>
            </div>

            <div class="footer-links-bottom">
                <a href="#privacy">Privacy Policy</a>
                <a href="#terms">Terms of Service</a>
                <a href="#sitemap">Sitemap</a>
            </div>
        </div>
        <!-- Back to Top Button -->
        <button class="back-to-top" id="backToTop">
            <svg viewBox="0 0 24 24" fill="currentColor">
                <path d="M7.41 15.41L12 10.83l4.59 4.58L18 14l-6-6-6 6z" />
            </svg>
        </button>
    </footer>

    <script src="{{ asset('assets/js/portfolio.js') }}"></script>
</body>

</html>
