<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Events Management - NaTeSA</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Your existing CSS styles remain the same */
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

        .btn-success {
            background: var(--success);
        }

        .btn-success:hover {
            background: #27ae60;
        }

        .btn-warning {
            background: var(--warning);
        }

        .btn-warning:hover {
            background: #d35400;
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
            color: black;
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
            color: var(--dark);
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
            color: var(--dark);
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

        /* Events Management Section */
        .events-management {
            background: white;
            padding-top: 120px;
            min-height: 100vh;
        }

        .admin-controls {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding: 20px;
            background: var(--light);
            border-radius: 8px;
        }

        .admin-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .admin-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: var(--secondary);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 1.2rem;
        }

        .events-form {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: var(--shadow);
            margin-bottom: 40px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--primary);
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-family: inherit;
            font-size: 1rem;
        }

        .form-group textarea {
            min-height: 120px;
            resize: vertical;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .events-list {
            display: grid;
            gap: 20px;
        }

        .event-card {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: var(--transition);
        }

        .event-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .event-image {
            height: 200px;
            background-size: cover;
            background-position: center;
        }

        .event-content {
            padding: 20px;
        }

        .event-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 15px;
        }

        .event-title {
            font-size: 1.3rem;
            color: var(--primary);
            margin-bottom: 5px;
        }

        .event-date {
            background: var(--secondary);
            color: white;
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 0.9rem;
            font-weight: 600;
        }

        .event-meta {
            display: flex;
            gap: 15px;
            margin-bottom: 15px;
            font-size: 0.9rem;
            color: #666;
        }

        .event-actions {
            display: flex;
            gap: 10px;
            margin-top: 15px;
        }

        .btn-small {
            padding: 8px 15px;
            font-size: 0.9rem;
        }

        .no-events {
            text-align: center;
            padding: 40px;
            color: #666;
        }

        .no-events i {
            font-size: 3rem;
            margin-bottom: 15px;
            color: #ddd;
        }

        /* Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 2000;
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background: white;
            width: 90%;
            max-width: 500px;
            border-radius: 8px;
            padding: 30px;
            position: relative;
        }

        .modal-close {
            position: absolute;
            top: 15px;
            right: 15px;
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: #666;
        }

        .modal-title {
            margin-bottom: 20px;
            color: var(--primary);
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
        @media (max-width: 992px) {
            .form-row {
                grid-template-columns: 1fr;
            }
        }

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
            
            .admin-controls {
                flex-direction: column;
                gap: 20px;
                align-items: flex-start;
            }
            
            .event-header {
                flex-direction: column;
                gap: 10px;
            }
            
            .event-actions {
                flex-wrap: wrap;
            }
        }

        /* Loading spinner */
        .loading {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255,255,255,.3);
            border-radius: 50%;
            border-top-color: #fff;
            animation: spin 1s ease-in-out infinite;
            margin-right: 10px;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .hidden {
            display: none;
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
                                <a href="resources.php"><i class="fas fa-book-open"></i> Resource Hub</a>
                                <a href="gallery.html"><i class="fas fa-images"></i> Photo Gallery</a>
                                <a href="contact.html"><i class="fas fa-envelope"></i> Contact Us</a>
                            </div>
                        </li>
                        <li><a href="events.html" class="active"><i class="fas fa-calendar-alt"></i> Events</a></li>
                        <li><a href="resources.php"><i class="fas fa-book"></i> Resources</a></li>
                    </ul>
                </div>
                
                <div class="menu-toggle">
                    <i class="fas fa-bars"></i>
                </div>
            </nav>
        </div>
    </header>

    <!-- Events Management Section -->
    <section class="events-management" id="events">
        <div class="container">
            <div class="section-title">
                <h2>Events Management</h2>
                <p>Create, edit, and manage events for the NaTeSA community</p>
            </div>
            
            <div class="admin-controls">
                <div class="admin-info">
                    <div class="admin-avatar">NEC</div>
                    <div>
                        <h3>National Executive Committee</h3>
                        <p>Full administrative access</p>
                    </div>
                </div>
                <button class="btn" id="addEventBtn">
                    <i class="fas fa-plus"></i> Add New Event
                </button>
            </div>
            
            <!-- Event Form (Initially Hidden) -->
            <div class="events-form" id="eventForm" style="display: none;">
                <h3 id="formTitle">Add New Event</h3>
                <form id="eventFormElement">
                    <input type="hidden" id="eventId">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="eventTitle">Event Title</label>
                            <input type="text" id="eventTitle" required>
                        </div>
                        <div class="form-group">
                            <label for="eventDate">Event Date</label>
                            <input type="date" id="eventDate" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="eventTime">Event Time</label>
                            <input type="time" id="eventTime" required>
                        </div>
                        <div class="form-group">
                            <label for="eventLocation">Location</label>
                            <input type="text" id="eventLocation" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="eventDescription">Event Description</label>
                        <textarea id="eventDescription" required></textarea>
                    </div>
                    <div class="form-group">
                        <label for="eventImage">Event Image URL</label>
                        <input type="url" id="eventImage" placeholder="https://example.com/image.jpg">
                    </div>
                    <div class="form-group">
                        <label for="eventCategory">Category</label>
                        <select id="eventCategory">
                            <option value="academic">Academic</option>
                            <option value="cultural">Cultural</option>
                            <option value="social">Social</option>
                            <option value="sports">Sports</option>
                            <option value="leadership">Leadership</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <button type="submit" class="btn btn-success" id="submitBtn">
                            <span class="loading hidden"></span>
                            <span id="submitText">Add Event</span>
                        </button>
                        <button type="button" class="btn btn-accent" id="cancelBtn">Cancel</button>
                    </div>
                </form>
            </div>
            
            <!-- Events List -->
            <div class="events-list" id="eventsList">
                <div class="no-events">
                    <i class="fas fa-spinner fa-spin"></i>
                    <h3>Loading Events...</h3>
                </div>
            </div>
        </div>
    </section>

    <!-- Delete Confirmation Modal -->
    <div class="modal" id="deleteModal">
        <div class="modal-content">
            <button class="modal-close" id="closeDeleteModal">&times;</button>
            <h3 class="modal-title">Confirm Deletion</h3>
            <p>Are you sure you want to delete this event? This action cannot be undone.</p>
            <div style="margin-top: 20px; display: flex; gap: 10px; justify-content: flex-end;">
                <button class="btn btn-accent" id="confirmDelete">Delete</button>
                <button class="btn" id="cancelDelete">Cancel</button>
            </div>
        </div>
    </div>

    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <h3>About NaTeSA</h3>
                    <p>The National Tertiary Students Association is the premier organization representing tertiary students nationwide.</p>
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
                        <li><a href="home.php">Home</a></li>
                        <li><a href="events.html">Events</a></li>
                        <li><a href="resources.php">Resources</a></li>
                        <li><a href="membership.html">Membership</a></li>
                        <li><a href="contact.html">Contact Us</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Contact Info</h3>
                    <ul class="contact-info">
                        <li><i class="fas fa-map-marker-alt"></i> 123 University Ave, Campus Town</li>
                        <li><i class="fas fa-phone"></i> (123) 456-7890</li>
                        <li><i class="fas fa-envelope"></i> info@natesa.org</li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; 2023 NaTeSA - National Tertiary Students Association. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Database simulation (in a real app, this would be server-side)
        // For demonstration, we'll use localStorage to simulate a database
        const DB_NAME = 'natesa_events_db';
        
        // Initialize database if it doesn't exist
        function initializeDatabase() {
            if (!localStorage.getItem(DB_NAME)) {
                const sampleEvents = [
                    {
                        id: 1,
                        title: "Annual Leadership Conference 2023",
                        date: "2023-06-25",
                        time: "09:00",
                        location: "Central Campus Auditorium",
                        description: "Join us for the biggest student leadership event of the year featuring keynote speakers, workshops, and networking opportunities.",
                        image: "https://images.unsplash.com/photo-1523580494863-6f3031224c94?ixlib=rb-4.0.3&auto=format&fit=crop&w=1950&q=80",
                        category: "leadership"
                    },
                    {
                        id: 2,
                        title: "Career Fair 2023",
                        date: "2023-07-15",
                        time: "10:00",
                        location: "University Main Hall",
                        description: "Connect with top employers and explore career opportunities. Bring your CV and be prepared for on-the-spot interviews.",
                        image: "https://images.unsplash.com/photo-1553877522-43269d4ea984?ixlib=rb-4.0.3&auto=format&fit=crop&w=1950&q=80",
                        category: "academic"
                    },
                    {
                        id: 3,
                        title: "Cultural Festival",
                        date: "2023-08-20",
                        time: "14:00",
                        location: "City Park",
                        description: "Celebrate diversity with food, music, and performances from different cultures represented in our student community.",
                        image: "https://images.unsplash.com/photo-1533174072545-7a4b6ad7a6c3?ixlib=rb-4.0.3&auto=format&fit=crop&w=1950&q=80",
                        category: "cultural"
                    }
                ];
                localStorage.setItem(DB_NAME, JSON.stringify(sampleEvents));
            }
        }

        // Get all events from the database
        function getEventsFromDB() {
            const events = localStorage.getItem(DB_NAME);
            return events ? JSON.parse(events) : [];
        }

        // Save events to the database
        function saveEventsToDB(events) {
            localStorage.setItem(DB_NAME, JSON.stringify(events));
        }

        // Add a new event to the database
        function addEventToDB(eventData) {
            return new Promise((resolve) => {
                // Simulate API delay
                setTimeout(() => {
                    const events = getEventsFromDB();
                    const newId = events.length > 0 ? Math.max(...events.map(e => e.id)) + 1 : 1;
                    const newEvent = { id: newId, ...eventData };
                    events.push(newEvent);
                    saveEventsToDB(events);
                    resolve(newEvent);
                }, 500);
            });
        }

        // Update an event in the database
        function updateEventInDB(id, eventData) {
            return new Promise((resolve) => {
                // Simulate API delay
                setTimeout(() => {
                    const events = getEventsFromDB();
                    const index = events.findIndex(e => e.id === id);
                    if (index !== -1) {
                        events[index] = { id, ...eventData };
                        saveEventsToDB(events);
                        resolve(events[index]);
                    } else {
                        resolve(null);
                    }
                }, 500);
            });
        }

        // Delete an event from the database
        function deleteEventFromDB(id) {
            return new Promise((resolve) => {
                // Simulate API delay
                setTimeout(() => {
                    const events = getEventsFromDB();
                    const filteredEvents = events.filter(e => e.id !== id);
                    saveEventsToDB(filteredEvents);
                    resolve(true);
                }, 500);
            });
        }

        // DOM Elements
        const eventsList = document.getElementById('eventsList');
        const eventForm = document.getElementById('eventForm');
        const eventFormElement = document.getElementById('eventFormElement');
        const formTitle = document.getElementById('formTitle');
        const submitBtn = document.getElementById('submitBtn');
        const submitText = document.getElementById('submitText');
        const loadingSpinner = submitBtn.querySelector('.loading');
        const cancelBtn = document.getElementById('cancelBtn');
        const addEventBtn = document.getElementById('addEventBtn');
        const deleteModal = document.getElementById('deleteModal');
        const closeDeleteModal = document.getElementById('closeDeleteModal');
        const confirmDelete = document.getElementById('confirmDelete');
        const cancelDelete = document.getElementById('cancelDelete');

        // Form fields
        const eventId = document.getElementById('eventId');
        const eventTitle = document.getElementById('eventTitle');
        const eventDate = document.getElementById('eventDate');
        const eventTime = document.getElementById('eventTime');
        const eventLocation = document.getElementById('eventLocation');
        const eventDescription = document.getElementById('eventDescription');
        const eventImage = document.getElementById('eventImage');
        const eventCategory = document.getElementById('eventCategory');

        // State variables
        let isEditing = false;
        let eventToDelete = null;

        // Initialize the page
        document.addEventListener('DOMContentLoaded', function() {
            initializeDatabase();
            loadEvents();
            setupEventListeners();
        });

        // Set up event listeners
        function setupEventListeners() {
            addEventBtn.addEventListener('click', showAddForm);
            cancelBtn.addEventListener('click', hideForm);
            eventFormElement.addEventListener('submit', handleFormSubmit);
            closeDeleteModal.addEventListener('click', hideDeleteModal);
            cancelDelete.addEventListener('click', hideDeleteModal);
            confirmDelete.addEventListener('click', deleteEvent);
            
            // Close modal when clicking outside
            deleteModal.addEventListener('click', function(e) {
                if (e.target === deleteModal) {
                    hideDeleteModal();
                }
            });
        }

        // Load events from database
        function loadEvents() {
            const events = getEventsFromDB();
            displayEvents(events);
        }

        // Display events in the list
        function displayEvents(events) {
            if (events.length === 0) {
                eventsList.innerHTML = `
                    <div class="no-events">
                        <i class="far fa-calendar-times"></i>
                        <h3>No Events Yet</h3>
                        <p>Click the "Add New Event" button to create your first event.</p>
                    </div>
                `;
                return;
            }

            // Sort events by date (soonest first)
            const sortedEvents = [...events].sort((a, b) => new Date(a.date) - new Date(b.date));
            
            eventsList.innerHTML = sortedEvents.map(event => `
                <div class="event-card" data-id="${event.id}">
                    <div class="event-image" style="background-image: url('${event.image || 'https://images.unsplash.com/photo-1505373877841-8d25f7d46678?ixlib=rb-4.0.3&auto=format&fit=crop&w=1950&q=80'}')"></div>
                    <div class="event-content">
                        <div class="event-header">
                            <div>
                                <h3 class="event-title">${event.title}</h3>
                                <div class="event-meta">
                                    <span><i class="fas fa-map-marker-alt"></i> ${event.location}</span>
                                    <span><i class="fas fa-tag"></i> ${event.category}</span>
                                </div>
                            </div>
                            <div class="event-date">${formatDate(event.date)}</div>
                        </div>
                        <p>${event.description}</p>
                        <div class="event-meta">
                            <span><i class="far fa-clock"></i> ${event.time}</span>
                        </div>
                        <div class="event-actions">
                            <button class="btn btn-warning btn-small edit-btn" data-id="${event.id}">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            <button class="btn btn-accent btn-small delete-btn" data-id="${event.id}">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </div>
                    </div>
                </div>
            `).join('');

            // Add event listeners to edit and delete buttons
            document.querySelectorAll('.edit-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const id = parseInt(this.getAttribute('data-id'));
                    editEvent(id);
                });
            });

            document.querySelectorAll('.delete-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const id = parseInt(this.getAttribute('data-id'));
                    showDeleteModal(id);
                });
            });
        }

        // Show the add event form
        function showAddForm() {
            isEditing = false;
            formTitle.textContent = 'Add New Event';
            submitText.textContent = 'Add Event';
            eventForm.style.display = 'block';
            eventFormElement.reset();
            eventId.value = '';
            
            // Scroll to form
            eventForm.scrollIntoView({ behavior: 'smooth' });
        }

        // Hide the form
        function hideForm() {
            eventForm.style.display = 'none';
        }

        // Handle form submission
        async function handleFormSubmit(e) {
            e.preventDefault();
            
            // Show loading state
            loadingSpinner.classList.remove('hidden');
            submitBtn.disabled = true;
            
            const eventData = {
                title: eventTitle.value,
                date: eventDate.value,
                time: eventTime.value,
                location: eventLocation.value,
                description: eventDescription.value,
                image: eventImage.value,
                category: eventCategory.value
            };
            
            try {
                if (isEditing) {
                    // Update existing event
                    const id = parseInt(eventId.value);
                    await updateEvent(id, eventData);
                } else {
                    // Add new event
                    await addEvent(eventData);
                }
                
                // Hide form and reload events
                hideForm();
                loadEvents();
                
                // Show success message
                alert(`Event ${isEditing ? 'updated' : 'added'} successfully!`);
            } catch (error) {
                console.error('Error saving event:', error);
                alert('An error occurred while saving the event. Please try again.');
            } finally {
                // Hide loading state
                loadingSpinner.classList.add('hidden');
                submitBtn.disabled = false;
            }
        }

        // Add a new event
        async function addEvent(eventData) {
            const newEvent = await addEventToDB(eventData);
            console.log('Event added to database:', newEvent);
        }

        // Edit an existing event
        function editEvent(id) {
            const events = getEventsFromDB();
            const event = events.find(e => e.id === id);
            if (!event) return;
            
            isEditing = true;
            formTitle.textContent = 'Edit Event';
            submitText.textContent = 'Update Event';
            
            // Populate form with event data
            eventId.value = event.id;
            eventTitle.value = event.title;
            eventDate.value = event.date;
            eventTime.value = event.time;
            eventLocation.value = event.location;
            eventDescription.value = event.description;
            eventImage.value = event.image;
            eventCategory.value = event.category;
            
            eventForm.style.display = 'block';
            eventForm.scrollIntoView({ behavior: 'smooth' });
        }

        // Update an existing event
        async function updateEvent(id, eventData) {
            const updatedEvent = await updateEventInDB(id, eventData);
            if (updatedEvent) {
                console.log('Event updated in database:', updatedEvent);
            } else {
                throw new Error('Event not found');
            }
        }

        // Show delete confirmation modal
        function showDeleteModal(id) {
            eventToDelete = id;
            deleteModal.style.display = 'flex';
        }

        // Hide delete confirmation modal
        function hideDeleteModal() {
            deleteModal.style.display = 'none';
            eventToDelete = null;
        }

        // Delete an event
        async function deleteEvent() {
            if (!eventToDelete) return;
            
            try {
                await deleteEventFromDB(eventToDelete);
                console.log('Event deleted from database with ID:', eventToDelete);
                loadEvents();
                hideDeleteModal();
                alert('Event deleted successfully!');
            } catch (error) {
                console.error('Error deleting event:', error);
                alert('An error occurred while deleting the event. Please try again.');
            }
        }

        // Format date for display
        function formatDate(dateString) {
            const options = { year: 'numeric', month: 'short', day: 'numeric' };
            return new Date(dateString).toLocaleDateString('en-US', options);
        }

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
    </script>
</body>
</html>