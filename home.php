<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NaTeSA - Nazareth Tertiary Students Association</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Base Styles */
        :root {
            --primary: #1a4b8c;
            --secondary: #f8b739;
            --accent: #e63946;
            --light: #f8f9fa;
            --dark: #343a40;
            --gray: #6c757d;
            --success: #28a745;
            --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            line-height: 1.6;
            color: var(--dark);
            background-color: #f5f7fa;
        }
        
        a {
            text-decoration: none;
            color: inherit;
        }
        
        ul {
            list-style: none;
        }
        
        .container {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }
        
        .btn {
            display: inline-block;
            padding: 10px 20px;
            border-radius: 4px;
            font-weight: 600;
            text-align: center;
            cursor: pointer;
            transition: var(--transition);
            border: none;
        }
        
        .btn-primary {
            background-color: var(--primary);
            color: white;
        }
        
        .btn-primary:hover {
            background-color: #0d3a70;
            transform: translateY(-2px);
        }
        
        .btn-secondary {
            background-color: var(--secondary);
            color: var(--dark);
        }
        
        .btn-secondary:hover {
            background-color: #e6a229;
            transform: translateY(-2px);
        }
        
        .section {
            padding: 80px 0;
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 50px;
            position: relative;
        }
        
        .section-title h2 {
            font-size: 2.5rem;
            color: var(--primary);
            margin-bottom: 15px;
        }
        
        .section-title p {
            font-size: 1.1rem;
            color: var(--gray);
            max-width: 700px;
            margin: 0 auto;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background-color: var(--secondary);
        }
        
        /* Header Styles */
        header {
            background-color: white;
            box-shadow: var(--shadow);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
        }
        
        .logo {
            display: flex;
            align-items: center;
        }
        
        .logo img {
            height: 50px;
            margin-right: 10px;
        }
        
        .logo-text h1 {
            font-size: 1.5rem;
            color: var(--primary);
        }
        
        .logo-text span {
            font-size: 0.9rem;
            color: var(--gray);
        }
        
        .nav-links {
            display: flex;
        }
        
        .nav-links li {
            margin-left: 25px;
        }
        
        .nav-links a {
            font-weight: 600;
            color: var(--dark);
            transition: var(--transition);
            position: relative;
        }
        
        .nav-links a:hover {
            color: var(--primary);
        }
        
        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background-color: var(--primary);
            transition: var(--transition);
        }
        
        .nav-links a:hover::after {
            width: 100%;
        }
        
        .auth-buttons {
            display: flex;
            gap: 10px;
        }
        
        .mobile-menu-btn {
            display: none;
            font-size: 1.5rem;
            cursor: pointer;
        }
        
        /* Hero Section */
        .hero {
            background: linear-gradient(rgba(26, 75, 140, 0.8), rgba(26, 75, 140, 0.9)), url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 120px 0;
            text-align: center;
        }
        
        .hero-content {
            max-width: 800px;
            margin: 0 auto;
        }
        
        .hero h1 {
            font-size: 3.5rem;
            margin-bottom: 20px;
            line-height: 1.2;
        }
        
        .hero p {
            font-size: 1.2rem;
            margin-bottom: 30px;
            opacity: 0.9;
        }
        
        .hero-buttons {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 30px;
        }
        
        /* Features Section */
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }
        
        .feature-card {
            background: white;
            border-radius: 8px;
            padding: 30px;
            box-shadow: var(--shadow);
            transition: var(--transition);
            text-align: center;
        }
        
        .feature-card:hover {
            transform: translateY(-10px);
        }
        
        .feature-icon {
            font-size: 3rem;
            color: var(--primary);
            margin-bottom: 20px;
        }
        
        .feature-card h3 {
            font-size: 1.5rem;
            margin-bottom: 15px;
            color: var(--primary);
        }
        
        /* News & Events Section */
        .news-events {
            background-color: #f0f4f8;
        }
        
        .content-tabs {
            display: flex;
            justify-content: center;
            margin-bottom: 30px;
        }
        
        .tab-btn {
            padding: 10px 20px;
            background: none;
            border: none;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            border-bottom: 3px solid transparent;
            transition: var(--transition);
        }
        
        .tab-btn.active {
            color: var(--primary);
            border-bottom: 3px solid var(--primary);
        }
        
        .tab-content {
            display: none;
        }
        
        .tab-content.active {
            display: block;
        }
        
        .news-grid, .events-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
        }
        
        .news-card, .event-card {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: var(--transition);
        }
        
        .news-card:hover, .event-card:hover {
            transform: translateY(-5px);
        }
        
        .news-image, .event-image {
            height: 180px;
            background-color: #ddd;
            background-size: cover;
            background-position: center;
        }
        
        .news-content, .event-content {
            padding: 20px;
        }
        
        .news-meta, .event-meta {
            display: flex;
            justify-content: space-between;
            font-size: 0.9rem;
            color: var(--gray);
            margin-bottom: 10px;
        }
        
        .news-card h3, .event-card h3 {
            font-size: 1.2rem;
            margin-bottom: 10px;
            color: var(--primary);
        }
        
        .event-date {
            display: flex;
            align-items: center;
            margin-top: 15px;
            color: var(--accent);
            font-weight: 600;
        }
        
        .event-date i {
            margin-right: 5px;
        }
        
        /* Branches Section */
        .branches-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
        }
        
        .branch-card {
            background: white;
            border-radius: 8px;
            padding: 25px;
            box-shadow: var(--shadow);
            text-align: center;
            width: 200px;
            transition: var(--transition);
        }
        
        .branch-card:hover {
            transform: scale(1.05);
        }
        
        .branch-icon {
            font-size: 2.5rem;
            color: var(--primary);
            margin-bottom: 15px;
        }
        
        .branch-card h3 {
            font-size: 1.2rem;
            margin-bottom: 10px;
            color: var(--primary);
        }
        
        .branch-stats {
            display: flex;
            justify-content: space-around;
            margin-top: 15px;
            font-size: 0.9rem;
        }
        
        .stat {
            text-align: center;
        }
        
        .stat-value {
            font-weight: 700;
            font-size: 1.2rem;
            color: var(--primary);
        }
        
        .stat-label {
            font-size: 0.8rem;
            color: var(--gray);
        }
        
        /* Footer */
        footer {
            background-color: var(--dark);
            color: white;
            padding: 60px 0 20px;
        }
        
        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-bottom: 40px;
        }
        
        .footer-column h3 {
            font-size: 1.3rem;
            margin-bottom: 20px;
            color: var(--secondary);
        }
        
        .footer-links li {
            margin-bottom: 10px;
        }
        
        .footer-links a {
            color: #ccc;
            transition: var(--transition);
        }
        
        .footer-links a:hover {
            color: var(--secondary);
            padding-left: 5px;
        }
        
        .contact-info li {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .contact-info i {
            margin-right: 10px;
            color: var(--secondary);
        }
        
        .social-links {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }
        
        .social-links a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            transition: var(--transition);
        }
        
        .social-links a:hover {
            background-color: var(--secondary);
            color: var(--dark);
        }
        
        .copyright {
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            font-size: 0.9rem;
            color: #aaa;
        }
        
        /* Responsive Styles */
        @media (max-width: 992px) {
            .hero h1 {
                font-size: 2.8rem;
            }
            
            .section-title h2 {
                font-size: 2.2rem;
            }
        }
        
        @media (max-width: 768px) {
            .nav-links, .auth-buttons {
                display: none;
            }
            
            .mobile-menu-btn {
                display: block;
            }
            
            .hero h1 {
                font-size: 2.3rem;
            }
            
            .hero-buttons {
                flex-direction: column;
                align-items: center;
            }
            
            .hero-buttons .btn {
                width: 100%;
                max-width: 300px;
                margin-bottom: 10px;
            }
            
            .section {
                padding: 60px 0;
            }
        }
        
        @media (max-width: 576px) {
            .hero {
                padding: 80px 0;
            }
            
            .hero h1 {
                font-size: 2rem;
            }
            
            .section-title h2 {
                font-size: 1.8rem;
            }
            
            .feature-card, .news-card, .event-card {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="container">
            <nav class="navbar">
                <div class="logo">
                    <img src="logo.png.jpg" alt="NaTeSA Logo">
                    <div class="logo-text">
                        <h1>NaTeSA</h1>
                        <span>Nazareth Tertiary Students Association</span>
                    </div>
                </div>
                
                <ul class="nav-links">
                    <li><a href="#" class="active">Home</a></li>
                    <li><a href="#">About</a></li>
                    <li><a href="#">Events</a></li>
                    <li><a href="#">News</a></li>
                    <li><a href="#">Resources</a></li>
                    <li><a href="#">Contact</a></li>
                </ul>
                
                <div class="auth-buttons">
                    <a href="login.php" class="btn btn-primary">Login</a>
                    <a href="#" class="btn btn-secondary">Register</a>
                </div>
                
                <div class="mobile-menu-btn">
                    <i class="fas fa-bars"></i>
                </div>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <h1>Empowering Students for Academic Excellence</h1>
                <p>Welcome to the Nazareth Tertiary Students Association (NaTeSA) - Bridging the gap between university and industry through community, leadership, and skill development.</p>
                <div class="hero-buttons">
                    <a href="login.php" class="btn btn-primary">Join Our Community</a>
                    <a href="#" class="btn btn-secondary">Learn More</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="section">
        <div class="container">
            <div class="section-title">
                <h2>What We Offer</h2>
                <p>NaTeSA provides comprehensive support and opportunities for tertiary students to excel academically and develop essential life skills.</p>
            </div>
            
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <h3>Academic Support</h3>
                    <p>Access study materials, tutoring, and academic guidance to help you succeed in your studies.</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3>Community Building</h3>
                    <p>Connect with fellow students from various universities and build lifelong relationships.</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-briefcase"></i>
                    </div>
                    <h3>Career Development</h3>
                    <p>Gain industry insights, career guidance, and networking opportunities for your future.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- News & Events Section -->
    <section class="section news-events">
        <div class="container">
            <div class="section-title">
                <h2>Latest Updates</h2>
                <p>Stay informed about the latest news and upcoming events in the NaTeSA community.</p>
            </div>
            
            <div class="content-tabs">
                <button class="tab-btn active" data-tab="news">News & Announcements</button>
                <button class="tab-btn" data-tab="events">Upcoming Events</button>
            </div>
            
            <div id="news" class="tab-content active">
                <div class="news-grid">
                    <div class="news-card">
                        <div class="news-image" style="background-image: url('https://images.unsplash.com/photo-1582573618383-1ac2a3180c5a?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80');"></div>
                        <div class="news-content">
                            <div class="news-meta">
                                <span>June 15, 2023</span>
                                <span>By NEC</span>
                            </div>
                            <h3>New Leadership Workshop Series</h3>
                            <p>We're excited to announce a new series of leadership workshops starting next month. Register now to secure your spot!</p>
                        </div>
                    </div>
                    
                    <div class="news-card">
                        <div class="news-image" style="background-image: url('https://images.unsplash.com/photo-1553877522-43269d4ea984?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80');"></div>
                        <div class="news-content">
                            <div class="news-meta">
                                <span>June 10, 2023</span>
                                <span>By BEC - UCT</span>
                            </div>
                            <h3>Academic Excellence Awards</h3>
                            <p>Congratulations to our members who achieved academic excellence in the past semester. View the full list of awardees.</p>
                        </div>
                    </div>
                    
                    <div class="news-card">
                        <div class="news-image" style="background-image: url('https://images.unsplash.com/photo-1521737711867-e3b97375f902?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80');"></div>
                        <div class="news-content">
                            <div class="news-meta">
                                <span>June 5, 2023</span>
                                <span>By NEC</span>
                            </div>
                            <h3>New Branch Launch: Wits University</h3>
                            <p>We're proud to announce the establishment of a new NaTeSA branch at the University of the Witwatersrand.</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div id="events" class="tab-content">
                <div class="events-grid">
                    <div class="event-card">
                        <div class="event-image" style="background-image: url('https://images.unsplash.com/photo-1540575467063-178a50c2df87?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80');"></div>
                        <div class="event-content">
                            <h3>Career Guidance Seminar</h3>
                            <p>Join industry professionals as they share insights on career paths and opportunities after graduation.</p>
                            <div class="event-date">
                                <i class="far fa-calendar-alt"></i>
                                <span>June 25, 2023 | 2:00 PM</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="event-card">
                        <div class="event-image" style="background-image: url('https://images.unsplash.com/photo-1511578314322-379afb476865?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80');"></div>
                        <div class="event-content">
                            <h3>Study Skills Workshop</h3>
                            <p>Learn effective study techniques and time management strategies to excel in your academic journey.</p>
                            <div class="event-date">
                                <i class="far fa-calendar-alt"></i>
                                <span>July 5, 2023 | 10:00 AM</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="event-card">
                        <div class="event-image" style="background-image: url('https://images.unsplash.com/photo-1492684223066-81342ee5ff30?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80');"></div>
                        <div class="event-content">
                            <h3>Annual General Meeting</h3>
                            <p>All members are invited to our Annual General Meeting to discuss progress and future plans.</p>
                            <div class="event-date">
                                <i class="far fa-calendar-alt"></i>
                                <span>July 15, 2023 | 9:00 AM</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Branches Section -->
    <section class="section">
        <div class="container">
            <div class="section-title">
                <h2>Our Branches</h2>
                <p>NaTeSA has established branches at major universities across South Africa, each serving their campus community.</p>
            </div>
            
            <div class="branches-container">
                <div class="branch-card">
                    <div class="branch-icon">
                        <i class="fas fa-university"></i>
                    </div>
                    <h3>University of Zululand</h3>
                    <p>Established: 2000</p>
                    <div class="branch-stats">
                        <div class="stat">
                            <div class="stat-value">245</div>
                            <div class="stat-label">Members</div>
                        </div>
                        <div class="stat">
                            <div class="stat-value">89</div>
                            <div class="stat-label">Alumni</div>
                        </div>
                    </div>
                </div>
                
                <div class="branch-card">
                    <div class="branch-icon">
                        <i class="fas fa-university"></i>
                    </div>
                    <h3>Durban University of Technology</h3>
                    <p>Established: 2000</p>
                    <div class="branch-stats">
                        <div class="stat">
                            <div class="stat-value">312</div>
                            <div class="stat-label">Members</div>
                        </div>
                        <div class="stat">
                            <div class="stat-value">124</div>
                            <div class="stat-label">Alumni</div>
                        </div>
                    </div>
                </div>
                
                <div class="branch-card">
                    <div class="branch-icon">
                        <i class="fas fa-university"></i>
                    </div>
                    <h3>Mangosuthu University of Technology</h3>
                    <p>Established: 2000</p>
                    <div class="branch-stats">
                        <div class="stat">
                            <div class="stat-value">198</div>
                            <div class="stat-label">Members</div>
                        </div>
                        <div class="stat">
                            <div class="stat-value">67</div>
                            <div class="stat-label">Alumni</div>
                        </div>
                    </div>
                </div>
                
                <div class="branch-card">
                    <div class="branch-icon">
                        <i class="fas fa-university"></i>
                    </div>
                    <h3>University of Cape Town</h3>
                    <p>Established: 2005</p>
                    <div class="branch-stats">
                        <div class="stat">
                            <div class="stat-value">156</div>
                            <div class="stat-label">Members</div>
                        </div>
                        <div class="stat">
                            <div class="stat-value">45</div>
                            <div class="stat-label">Alumni</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <h3>About NaTeSA</h3>
                    <p>The Nazareth Tertiary Students Association (NaTeSA) is a non-profit organization for tertiary students who are members of the Nazareth Baptist Church EBulheni.</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                
                <div class="footer-column">
                    <h3>Quick Links</h3>
                    <ul class="footer-links">
                        <li><a href="#">Home</a></li>
                        <li><a href="#">About Us</a></li>
                        <li><a href="#">Events</a></li>
                        <li><a href="#">News</a></li>
                        <li><a href="#">Resources</a></li>
                        <li><a href="#">Contact</a></li>
                    </ul>
                </div>
                
                <div class="footer-column">
                    <h3>Contact Us</h3>
                    <ul class="contact-info">
                        <li><i class="fas fa-envelope"></i> info@natesa.org.za</li>
                        <li><i class="fas fa-phone"></i> +27 12 345 6789</li>
                        <li><i class="fas fa-map-marker-alt"></i> 123 Education Street, Pretoria, South Africa</li>
                    </ul>
                </div>
                
                <div class="footer-column">
                    <h3>Newsletter</h3>
                    <p>Subscribe to our newsletter to receive updates about events and opportunities.</p>
                    <form>
                        <input type="email" placeholder="Your email address" style="width: 100%; padding: 10px; margin: 10px 0; border-radius: 4px; border: none;">
                        <button type="submit" class="btn btn-secondary" style="width: 100%;">Subscribe</button>
                    </form>
                </div>
            </div>
            
            <div class="copyright">
                <p>&copy; 2023 Nazareth Tertiary Students Association. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Tab functionality for News & Events section
        document.addEventListener('DOMContentLoaded', function() {
            const tabBtns = document.querySelectorAll('.tab-btn');
            const tabContents = document.querySelectorAll('.tab-content');
            
            tabBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    // Remove active class from all buttons and contents
                    tabBtns.forEach(b => b.classList.remove('active'));
                    tabContents.forEach(c => c.classList.remove('active'));
                    
                    // Add active class to clicked button
                    btn.classList.add('active');
                    
                    // Show corresponding content
                    const tabId = btn.getAttribute('data-tab');
                    document.getElementById(tabId).classList.add('active');
                });
            });
            
            // Mobile menu functionality
            const mobileMenuBtn = document.querySelector('.mobile-menu-btn');
            const navLinks = document.querySelector('.nav-links');
            const authButtons = document.querySelector('.auth-buttons');
            
            mobileMenuBtn.addEventListener('click', () => {
                navLinks.style.display = navLinks.style.display === 'flex' ? 'none' : 'flex';
                authButtons.style.display = authButtons.style.display === 'flex' ? 'none' : 'flex';
                
                // Adjust styles for mobile
                if (navLinks.style.display === 'flex') {
                    navLinks.style.flexDirection = 'column';
                    navLinks.style.position = 'absolute';
                    navLinks.style.top = '80px';
                    navLinks.style.left = '0';
                    navLinks.style.width = '100%';
                    navLinks.style.backgroundColor = 'white';
                    navLinks.style.padding = '20px';
                    navLinks.style.boxShadow = '0 4px 6px rgba(0,0,0,0.1)';
                    
                    authButtons.style.flexDirection = 'column';
                    authButtons.style.position = 'absolute';
                    authButtons.style.top = '280px';
                    authButtons.style.left = '0';
                    authButtons.style.width = '100%';
                    authButtons.style.padding = '0 20px';
                } else {
                    navLinks.style = '';
                    authButtons.style = '';
                }
            });
        });
    </script>
</body>
</html>