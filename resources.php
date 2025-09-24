<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Useful Resources - NaTeSA</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Base Styles */
        :root {
            --primary: #2c3e50;
            --secondary: #3498db;
            --accent: #e74c3c;
            --light: #ecf0f1;
            --dark: #2c3e50;
            --success: #2ecc71;
            --warning: #f39c12;
            --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f9f9f9;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }

        section {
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
            color: #666;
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
            background: var(--secondary);
        }

        .btn {
            display: inline-block;
            padding: 12px 30px;
            background: var(--secondary);
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition);
        }

        .btn:hover {
            background: #2980b9;
            transform: translateY(-2px);
            box-shadow: var(--shadow);
        }

        .btn-accent {
            background: var(--accent);
        }

        .btn-accent:hover {
            background: #c0392b;
        }

        /* Header & Navigation */
        header {
            background: #3498db;
            box-shadow: var(--shadow);
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 0;
        }

        .logo {
            display: flex;
            align-items: center;
        }

        .logo h1 {
            font-size: 1.8rem;
            color: black;
        }

        .logo span {
            color: var(--secondary);
        }

        .nav-container {
            display: flex;
            align-items: center;
        }

        .nav-links {
            display: flex;
            list-style: none;
            margin-right: 30px;
        }

        .nav-links li {
            margin-left: 30px;
            position: relative;
        }

        .nav-links a {
            text-decoration: none;
            color: black;
            font-weight: 500;
            transition: var(--transition);
            position: relative;
            display: flex;
            align-items: center;
        }

        .nav-links a i {
            margin-right: 5px;
        }

        .nav-links a:hover {
            color: var(--secondary);
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--secondary);
            transition: var(--transition);
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        /* Quick Links Dropdown */
        .quick-links-dropdown {
            position: relative;
        }

        .quick-links-menu {
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            background: white;
            min-width: 250px;
            box-shadow: var(--shadow);
            border-radius: 4px;
            padding: 10px 0;
            z-index: 1001;
        }

        .quick-links-dropdown:hover .quick-links-menu {
            display: block;
            animation: fadeIn 0.3s ease;
        }

        .quick-links-menu a {
            display: block;
            padding: 10px 20px;
            color: black;
            text-decoration: none;
            transition: var(--transition);
        }

        .quick-links-menu a:hover {
            background: var(--light);
            color: var(--secondary);
            padding-left: 25px;
        }

        .quick-links-menu a i {
            width: 20px;
            text-align: center;
            margin-right: 10px;
        }

        .auth-buttons {
            display: flex;
            gap: 15px;
        }

        .menu-toggle {
            display: none;
            font-size: 1.5rem;
            cursor: pointer;
        }

        /* Resources Section */
        .resources {
            background: white;
            padding-top: 120px;
        }

        .resources-intro {
            text-align: center;
            max-width: 800px;
            margin: 0 auto 50px;
            color: #666;
            font-size: 1.1rem;
        }

        .resources-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 30px;
            margin-bottom: 50px;
        }

        .resource-card {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: var(--transition);
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .resource-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }

        .resource-header {
            padding: 25px;
            background: var(--light);
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .resource-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            color: white;
        }

        .resource-info h3 {
            color: var(--primary);
            margin-bottom: 5px;
        }

        .resource-info p {
            color: #666;
            font-size: 0.9rem;
        }

        .resource-content {
            padding: 25px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .resource-description {
            margin-bottom: 20px;
            color: #555;
        }

        .resource-features {
            list-style: none;
            margin-bottom: 20px;
        }

        .resource-features li {
            margin-bottom: 8px;
            display: flex;
            align-items: flex-start;
        }

        .resource-features li i {
            color: var(--success);
            margin-right: 10px;
            margin-top: 3px;
        }

        .resource-link {
            margin-top: auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .btn-outline {
            background: transparent;
            border: 2px solid var(--secondary);
            color: var(--secondary);
        }

        .btn-outline:hover {
            background: var(--secondary);
            color: white;
        }

        /* Resource Categories */
        .resource-categories {
            background: #f5f7fa;
            padding: 60px 0;
        }

        .categories-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .category-card {
            background: white;
            padding: 30px;
            border-radius: 8px;
            text-align: center;
            box-shadow: var(--shadow);
            transition: var(--transition);
        }

        .category-card:hover {
            transform: translateY(-5px);
        }

        .category-icon {
            font-size: 2.5rem;
            color: var(--secondary);
            margin-bottom: 15px;
        }

        .category-card h3 {
            margin-bottom: 10px;
            color: var(--primary);
        }

        /* Study Tips */
        .study-tips {
            background: white;
            padding: 60px 0;
        }

        .tips-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }

        .tip-card {
            background: var(--light);
            padding: 25px;
            border-radius: 8px;
            border-left: 4px solid var(--secondary);
        }

        .tip-card h3 {
            color: var(--primary);
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .tip-card h3 i {
            color: var(--secondary);
        }

        /* Footer */
        footer {
            background: var(--primary);
            color: white;
            padding: 60px 0 30px;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-bottom: 40px;
        }

        .footer-column h3 {
            margin-bottom: 20px;
            position: relative;
            padding-bottom: 10px;
        }

        .footer-column h3::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 2px;
            background: var(--secondary);
        }

        .footer-links {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 10px;
        }

        .footer-links a {
            color: #bbb;
            text-decoration: none;
            transition: var(--transition);
        }

        .footer-links a:hover {
            color: white;
            padding-left: 5px;
        }

        .contact-info {
            list-style: none;
        }

        .contact-info li {
            margin-bottom: 15px;
            display: flex;
            align-items: flex-start;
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
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            color: white;
            transition: var(--transition);
        }

        .social-links a:hover {
            background: var(--secondary);
            transform: translateY(-3px);
        }

        .footer-bottom {
            text-align: center;
            padding-top: 30px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .navbar {
                flex-wrap: wrap;
            }
            
            .nav-container {
                display: none;
                width: 100%;
                flex-direction: column;
                margin-top: 20px;
            }
            
            .nav-container.active {
                display: flex;
            }
            
            .nav-links {
                flex-direction: column;
                width: 100%;
                margin-right: 0;
                margin-bottom: 20px;
            }
            
            .nav-links li {
                margin: 10px 0;
            }
            
            .quick-links-menu {
                position: static;
                box-shadow: none;
                display: block;
                padding-left: 20px;
            }
            
            .auth-buttons {
                flex-direction: column;
                width: 100%;
            }
            
            .auth-buttons .btn {
                text-align: center;
                margin-bottom: 10px;
            }
            
            .menu-toggle {
                display: block;
            }
            
            .section-title h2 {
                font-size: 2rem;
            }
            
            .resources-grid {
                grid-template-columns: 1fr;
            }
            
            .resource-link {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>
    <!-- Header & Navigation -->
    <header>
        <div class="container">
            <nav class="navbar">
                <div class="logo">
                    <h1>NaTe<span>SA</span></h1>
                </div>
                
                <div class="nav-container">
                    <ul class="nav-links">
                        <li><a href="home.php"><i class="fas fa-home"></i> Home</a></li>
                        <li class="quick-links-dropdown">
                            <a href="#"><i class="fas fa-link"></i> Quick Links <i class="fas fa-chevron-down"></i></a>
                            <div class="quick-links-menu">
                                <a href="membership.html"><i class="fas fa-user-plus"></i> Member Registration</a>
                                <a href="events.html"><i class="fas fa-calendar-check"></i> Events Calendar</a>
                                <a href="news.html"><i class="fas fa-newspaper"></i> News & Announcements</a>
                                <a href="resources.html" class="active"><i class="fas fa-book-open"></i> Resource Hub</a>
                                <a href="gallery.html"><i class="fas fa-images"></i> Photo Gallery</a>
                                <a href="contact.html"><i class="fas fa-envelope"></i> Contact Us</a>
                            </div>
                        </li>
                        <li><a href="#resource-categories"><i class="fas fa-book"></i> Resources</a></li>
                    </ul>
                    

                </div>
                
                <div class="menu-toggle">
                    <i class="fas fa-bars"></i>
                </div>
            </nav>
        </div>
    </header>

    <!-- Resources Section -->
    <section class="resources" id="resources">
        <div class="container">
            <div class="section-title">
                <h2>Useful Resources</h2>
                <p>Curated collection of tools and platforms to enhance your learning and development</p>
            </div>
            
            <div class="resources-intro">
                <p>As a NaTeSA member, you have access to these carefully selected resources to support your academic journey and skill development. Whether you're learning to code, working on projects, or seeking answers to technical questions, these platforms will be invaluable.</p>
            </div>
            
            <div class="resources-grid">
                <!-- MDN Web Docs -->
                <div class="resource-card">
                    <div class="resource-header">
                        <div class="resource-icon" style="background: #0a0a23;">
                            <i class="fab fa-mdn"></i>
                        </div>
                        <div class="resource-info">
                            <h3>MDN Web Docs</h3>
                            <p>HTML, CSS, JavaScript Reference</p>
                        </div>
                    </div>
                    <div class="resource-content">
                        <p class="resource-description">The Mozilla Developer Network (MDN) Web Docs is the definitive resource for web developers, featuring comprehensive documentation for HTML, CSS, JavaScript, and web APIs.</p>
                        <ul class="resource-features">
                            <li><i class="fas fa-check"></i> Comprehensive web technology documentation</li>
                            <li><i class="fas fa-check"></i> Tutorials for beginners and advanced developers</li>
                            <li><i class="fas fa-check"></i> Interactive code examples</li>
                            <li><i class="fas fa-check"></i> Browser compatibility information</li>
                        </ul>
                        <div class="resource-link">
                            <a href="https://developer.mozilla.org" target="_blank" class="btn">Visit MDN</a>
                            <span>Free Resource</span>
                        </div>
                    </div>
                </div>
                
                <!-- W3Schools -->
                <div class="resource-card">
                    <div class="resource-header">
                        <div class="resource-icon" style="background: #04AA6D;">
                            <i class="fas fa-school"></i>
                        </div>
                        <div class="resource-info">
                            <h3>W3Schools</h3>
                            <p>Beginner-friendly Tutorials</p>
                        </div>
                    </div>
                    <div class="resource-content">
                        <p class="resource-description">W3Schools offers easy-to-understand tutorials, references, and examples for web development technologies. Perfect for beginners starting their coding journey.</p>
                        <ul class="resource-features">
                            <li><i class="fas fa-check"></i> Simple, step-by-step tutorials</li>
                            <li><i class="fas fa-check"></i> "Try it Yourself" code editor</li>
                            <li><i class="fas fa-check"></i> Quizzes and exercises</li>
                            <li><i class="fas fa-check"></i> Certifications available</li>
                        </ul>
                        <div class="resource-link">
                            <a href="https://www.w3schools.com" target="_blank" class="btn">Visit W3Schools</a>
                            <span>Free Resource</span>
                        </div>
                    </div>
                </div>
                
                <!-- GitHub -->
                <div class="resource-card">
                    <div class="resource-header">
                        <div class="resource-icon" style="background: #333;">
                            <i class="fab fa-github"></i>
                        </div>
                        <div class="resource-info">
                            <h3>GitHub</h3>
                            <p>Version Control and Code Sharing</p>
                        </div>
                    </div>
                    <div class="resource-content">
                        <p class="resource-description">GitHub is the world's leading platform for version control and collaboration. Host your code, contribute to open source, and build your developer portfolio.</p>
                        <ul class="resource-features">
                            <li><i class="fas fa-check"></i> Git repository hosting</li>
                            <li><i class="fas fa-check"></i> Collaboration tools</li>
                            <li><i class="fas fa-check"></i> GitHub Pages for hosting websites</li>
                            <li><i class="fas fa-check"></i> Free for students and open source</li>
                        </ul>
                        <div class="resource-link">
                            <a href="https://github.com" target="_blank" class="btn">Visit GitHub</a>
                            <span>Free for Students</span>
                        </div>
                    </div>
                </div>
                
                <!-- Stack Overflow -->
                <div class="resource-card">
                    <div class="resource-header">
                        <div class="resource-icon" style="background: #f48024;">
                            <i class="fab fa-stack-overflow"></i>
                        </div>
                        <div class="resource-info">
                            <h3>Stack Overflow</h3>
                            <p>Programming Q&A Community</p>
                        </div>
                    </div>
                    <div class="resource-content">
                        <p class="resource-description">Stack Overflow is the largest online community for programmers to learn, share knowledge, and get answers to their coding questions.</p>
                        <ul class="resource-features">
                            <li><i class="fas fa-check"></i> Millions of programming questions & answers</li>
                            <li><i class="fas fa-check"></i> Community voting system</li>
                            <li><i class="fas fa-check"></i> Tag-based organization</li>
                            <li><i class="fas fa-check"></i> Reputation and badge system</li>
                        </ul>
                        <div class="resource-link">
                            <a href="https://stackoverflow.com" target="_blank" class="btn">Visit Stack Overflow</a>
                            <span>Free Resource</span>
                        </div>
                    </div>
                </div>
                
                <!-- FreeCodeCamp -->
                <div class="resource-card">
                    <div class="resource-header">
                        <div class="resource-icon" style="background: #0a0a23;">
                            <i class="fas fa-laptop-code"></i>
                        </div>
                        <div class="resource-info">
                            <h3>freeCodeCamp</h3>
                            <p>Interactive Coding Curriculum</p>
                        </div>
                    </div>
                    <div class="resource-content">
                        <p class="resource-description">freeCodeCamp offers a comprehensive, project-based curriculum to learn web development, data science, and more. Earn certifications while building real projects.</p>
                        <ul class="resource-features">
                            <li><i class="fas fa-check"></i> 3,000+ hour coding curriculum</li>
                            <li><i class="fas fa-check"></i> Hands-on projects</li>
                            <li><i class="fas fa-check"></i> Free verified certifications</li>
                            <li><i class="fas fa-check"></i> Supportive community</li>
                        </ul>
                        <div class="resource-link">
                            <a href="https://www.freecodecamp.org" target="_blank" class="btn">Visit freeCodeCamp</a>
                            <span>Completely Free</span>
                        </div>
                    </div>
                </div>
                
                <!-- Codecademy -->
                <div class="resource-card">
                    <div class="resource-header">
                        <div class="resource-icon" style="background: #1F4056;">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <div class="resource-info">
                            <h3>Codecademy</h3>
                            <p>Interactive Coding Platform</p>
                        </div>
                    </div>
                    <div class="resource-content">
                        <p class="resource-description">Codecademy provides interactive coding courses in various programming languages and technologies. Learn by doing with their hands-on approach.</p>
                        <ul class="resource-features">
                            <li><i class="fas fa-check"></i> Interactive learning environment</li>
                            <li><i class="fas fa-check"></i> Career paths and skill paths</li>
                            <li><i class="fas fa-check"></i> Mobile app for learning on the go</li>
                            <li><i class="fas fa-check"></i> Free and Pro options available</li>
                        </ul>
                        <div class="resource-link">
                            <a href="https://www.codecademy.com" target="_blank" class="btn btn-outline">Visit Codecademy</a>
                            <span>Freemium</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Resource Categories -->
    <section class="resource-categories">
        <div class="container">
            <div class="section-title">
                <h2>Resource Categories</h2>
                <p>Find resources organized by learning goals and skill levels</p>
            </div>
            
            <div class="categories-grid">
                <div class="category-card">
                    <div class="category-icon">
                        <i class="fas fa-code"></i>
                    </div>
                    <h3>Web Development</h3>
                    <p>HTML, CSS, JavaScript, frameworks, and tools for building websites and web applications.</p>
                </div>
                
                <div class="category-card">
                    <div class="category-icon">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <h3>Mobile Development</h3>
                    <p>Resources for iOS, Android, and cross-platform mobile app development.</p>
                </div>
                
                <div class="category-card">
                    <div class="category-icon">
                        <i class="fas fa-database"></i>
                    </div>
                    <h3>Data Science</h3>
                    <p>Python, R, SQL, machine learning, and data visualization resources.</p>
                </div>
                
                <div class="category-card">
                    <div class="category-icon">
                        <i class="fas fa-gamepad"></i>
                    </div>
                    <h3>Game Development</h3>
                    <p>Tools, engines, and tutorials for creating games across different platforms.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Study Tips -->
    <section class="study-tips">
        <div class="container">
            <div class="section-title">
                <h2>Effective Learning Tips</h2>
                <p>Maximize your learning potential with these proven strategies</p>
            </div>
            
            <div class="tips-grid">
                <div class="tip-card">
                    <h3><i class="fas fa-bullseye"></i> Set Clear Goals</h3>
                    <p>Define what you want to achieve with specific, measurable goals. Break larger goals into smaller, manageable tasks.</p>
                </div>
                
                <div class="tip-card">
                    <h3><i class="fas fa-clock"></i> Practice Consistently</h3>
                    <p>Regular practice is more effective than occasional long sessions. Even 30 minutes daily can lead to significant progress.</p>
                </div>
                
                <div class="tip-card">
                    <h3><i class="fas fa-hands-helping"></i> Join Communities</h3>
                    <p>Engage with coding communities, participate in discussions, and don't hesitate to ask questions when you're stuck.</p>
                </div>
                
                <div class="tip-card">
                    <h3><i class="fas fa-project-diagram"></i> Build Projects</h3>
                    <p>Apply what you learn by building real projects. This reinforces knowledge and creates portfolio pieces.</p>
                </div>
                
                <div class="tip-card">
                    <h3><i class="fas fa-sync-alt"></i> Review Regularly</h3>
                    <p>Schedule time to review previously learned concepts to strengthen your understanding and retention.</p>
                </div>
                
                <div class="tip-card">
                    <h3><i class="fas fa-balance-scale"></i> Balance Theory & Practice</h3>
                    <p>Combine theoretical learning with hands-on practice. Understand concepts then immediately apply them.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer id="contact">
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <h3>About NaTeSA</h3>
                    <p>The National Tertiary Students Association is dedicated to empowering students through education, leadership development, and community engagement.</p>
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
                        <li><a href="index.html">Home</a></li>
                        <li><a href="about.html">About Us</a></li>
                        <li><a href="membership.html">Membership</a></li>
                        <li><a href="events.html">Events</a></li>
                        <li><a href="news.html">News</a></li>
                        <li><a href="resources.html">Resources</a></li>
                    </ul>
                </div>
                
                <div class="footer-column">
                    <h3>Contact Info</h3>
                    <ul class="contact-info">
                        <li><i class="fas fa-map-marker-alt"></i> 123 Education Avenue, Capital City</li>
                        <li><i class="fas fa-phone"></i> +1 (555) 123-4567</li>
                        <li><i class="fas fa-envelope"></i> info@natesa.org</li>
                        <li><i class="fas fa-clock"></i> Mon-Fri: 9:00 AM - 5:00 PM</li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; 2023 NaTeSA - National Tertiary Students Association. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        document.querySelector('.menu-toggle').addEventListener('click', function() {
            document.querySelector('.nav-container').classList.toggle('active');
        });

        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                
                const targetId = this.getAttribute('href');
                if(targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if(targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 80,
                        behavior: 'smooth'
                    });
                    
                    // Close mobile menu if open
                    document.querySelector('.nav-container').classList.remove('active');
                }
            });
        });

        // Resource card hover effects
        document.querySelectorAll('.resource-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-10px)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });

        // Add animation to category cards on scroll
        function animateOnScroll() {
            const categoryCards = document.querySelectorAll('.category-card');
            const tipCards = document.querySelectorAll('.tip-card');
            
            categoryCards.forEach((card, index) => {
                const cardTop = card.getBoundingClientRect().top;
                const windowHeight = window.innerHeight;
                
                if (cardTop < windowHeight - 100) {
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }
            });
            
            tipCards.forEach((card, index) => {
                const cardTop = card.getBoundingClientRect().top;
                const windowHeight = window.innerHeight;
                
                if (cardTop < windowHeight - 100) {
                    card.style.opacity = '1';
                    card.style.transform = 'translateX(0)';
                }
            });
        }

        // Initialize animations
        document.querySelectorAll('.category-card, .tip-card').forEach(card => {
            card.style.opacity = '0';
            card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
        });
        
        document.querySelectorAll('.category-card').forEach(card => {
            card.style.transform = 'translateY(30px)';
        });
        
        document.querySelectorAll('.tip-card').forEach((card, index) => {
            card.style.transform = index % 2 === 0 ? 'translateX(-30px)' : 'translateX(30px)';
        });

        window.addEventListener('scroll', animateOnScroll);
        window.addEventListener('load', animateOnScroll);
    </script>
</body>
</html>

