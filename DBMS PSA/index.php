<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Community Issue Reporting Platform</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Copy all your existing CSS here */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        :root {
            --primary: #2c3e50;
            --secondary: #3498db;
            --accent: #e74c3c;
            --success: #27ae60;
            --light: #ecf0f1;
            --dark: #2c3e50;
            --gray: #7f8c8d;
            --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        body {
            background-color: #f5f7fa;
            color: #333;
            line-height: 1.6;
        }

        a {
            text-decoration: none;
            color: var(--secondary);
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }

        /* Header Styles */
        header {
            background-color: var(--primary);
            color: white;
            padding: 1rem 0;
            box-shadow: var(--shadow);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1.5rem;
            font-weight: 700;
        }

        .logo i {
            color: var(--secondary);
        }

        nav ul {
            display: flex;
            list-style: none;
            gap: 1.5rem;
        }

        nav a {
            color: white;
            font-weight: 500;
            padding: 0.5rem 0;
            transition: color 0.3s;
        }

        nav a:hover {
            color: var(--secondary);
        }

        .auth-buttons {
            display: flex;
            gap: 1rem;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 1rem;
            color: white;
        }

        .user-info span {
            font-weight: 500;
        }

        .btn {
            padding: 0.6rem 1.2rem;
            border-radius: 4px;
            font-weight: 600;
            cursor: pointer;
            border: none;
            transition: all 0.3s;
        }

        .btn-primary {
            background-color: var(--secondary);
            color: white;
        }

        .btn-primary:hover {
            background-color: #2980b9;
        }

        .btn-outline {
            background-color: transparent;
            color: white;
            border: 2px solid white;
        }

        .btn-outline:hover {
            background-color: white;
            color: var(--primary);
        }

        .btn-success {
            background-color: var(--success);
            color: white;
        }

        .btn-danger {
            background-color: var(--accent);
            color: white;
        }

        .btn-sm {
            padding: 0.3rem 0.8rem;
            font-size: 0.9rem;
        }

        .mobile-menu-btn {
            display: none;
            background: none;
            border: none;
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
        }

        /* Hero Section */
        .hero {
            padding: 4rem 0;
            background: linear-gradient(135deg, var(--primary) 0%, #3498db 100%);
            color: white;
            text-align: center;
        }

        .hero h1 {
            font-size: 2.8rem;
            margin-bottom: 1rem;
        }

        .hero p {
            font-size: 1.2rem;
            max-width: 700px;
            margin: 0 auto 2rem;
            opacity: 0.9;
        }

        /* Features Section */
        .section-title {
            text-align: center;
            margin-bottom: 3rem;
            color: var(--primary);
            font-size: 2rem;
        }

        .features {
            padding: 4rem 0;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .feature-card {
            background-color: white;
            border-radius: 8px;
            padding: 2rem;
            box-shadow: var(--shadow);
            text-align: center;
            transition: transform 0.3s;
        }

        .feature-card:hover {
            transform: translateY(-5px);
        }

        .feature-icon {
            font-size: 2.5rem;
            color: var(--secondary);
            margin-bottom: 1rem;
        }

        .feature-card h3 {
            margin-bottom: 1rem;
            color: var(--primary);
        }

        /* Issues Section */
        .issues {
            padding: 4rem 0;
            background-color: var(--light);
        }

        .issue-filters {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }

        .filter-btn {
            padding: 0.5rem 1.5rem;
            background-color: white;
            border: 1px solid #ddd;
            border-radius: 30px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .filter-btn.active {
            background-color: var(--secondary);
            color: white;
            border-color: var(--secondary);
        }

        .issues-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.5rem;
        }

        .issue-card {
            background-color: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: var(--shadow);
            cursor: pointer;
            transition: transform 0.3s;
        }

        .issue-card:hover {
            transform: translateY(-5px);
        }

        .issue-img {
            height: 200px;
            width: 100%;
            object-fit: cover;
        }

        .issue-content {
            padding: 1.5rem;
        }

        .issue-title {
            font-size: 1.2rem;
            margin-bottom: 0.5rem;
            color: var(--primary);
        }

        .issue-meta {
            display: flex;
            justify-content: space-between;
            color: var(--gray);
            font-size: 0.9rem;
            margin-bottom: 1rem;
        }

        .issue-status {
            display: inline-block;
            padding: 0.3rem 0.8rem;
            border-radius: 30px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .status-pending {
            background-color: #fef9e7;
            color: #f39c12;
        }

        .status-in_progress {
            background-color: #e8f4fc;
            color: #3498db;
        }

        .status-resolved {
            background-color: #eafaf1;
            color: var(--success);
        }

        /* Report Issue Section */
        .report-issue {
            padding: 4rem 0;
        }

        .report-form {
            max-width: 700px;
            margin: 0 auto;
            background-color: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: var(--shadow);
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: var(--primary);
        }

        .form-control {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 1rem;
        }

        textarea.form-control {
            min-height: 150px;
            resize: vertical;
        }

        .file-upload {
            border: 2px dashed #ddd;
            padding: 2rem;
            text-align: center;
            cursor: pointer;
            transition: border-color 0.3s;
        }

        .file-upload:hover {
            border-color: var(--secondary);
        }

        /* Footer */
        footer {
            background-color: var(--primary);
            color: white;
            padding: 3rem 0 1.5rem;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .footer-column h3 {
            margin-bottom: 1.5rem;
            font-size: 1.2rem;
        }

        .footer-links {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 0.8rem;
        }

        .footer-links a {
            color: #ddd;
            transition: color 0.3s;
        }

        .footer-links a:hover {
            color: var(--secondary);
        }

        .copyright {
            text-align: center;
            padding-top: 1.5rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: #aaa;
            font-size: 0.9rem;
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.7);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }

        .modal-content {
            background-color: white;
            width: 90%;
            max-width: 500px;
            border-radius: 8px;
            padding: 2rem;
            position: relative;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .close-modal {
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: var(--gray);
        }

        .alert {
            padding: 1rem;
            border-radius: 4px;
            margin-bottom: 1rem;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        /* Responsive Styles */
        @media (max-width: 768px) {
            .header-content {
                flex-wrap: wrap;
            }

            nav {
                width: 100%;
                order: 3;
                margin-top: 1rem;
                display: none;
            }

            nav.active {
                display: block;
            }

            nav ul {
                flex-direction: column;
                gap: 0;
            }

            nav li {
                width: 100%;
                text-align: center;
                padding: 0.8rem 0;
                border-top: 1px solid rgba(255, 255, 255, 0.1);
            }

            .auth-buttons {
                margin-left: auto;
            }

            .mobile-menu-btn {
                display: block;
            }

            .hero h1 {
                font-size: 2.2rem;
            }

            .hero p {
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="container header-content">
            <div class="logo">
                <i class="fas fa-hands-helping"></i>
                <span>CommunityCare</span>
            </div>
            
            <button class="mobile-menu-btn" id="mobileMenuBtn">
                <i class="fas fa-bars"></i>
            </button>
            
            <nav id="mainNav">
                <ul>
                    <li><a href="#home">Home</a></li>
                    <li><a href="#report">Report Issue</a></li>
                    <li><a href="#issues">View Issues</a></li>
                    <li><a href="#features">Features</a></li>
                    <?php if(isset($_SESSION['user_id'])): ?>
                    <li><a href="#" id="myIssuesLink">My Issues</a></li>
                    <?php endif; ?>
                    <?php if(isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin'): ?>
                    <li><a href="admin.php">Admin Dashboard</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
            
            <?php if(isset($_SESSION['user_id'])): ?>
            <div class="user-info">
                <span>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                <button class="btn btn-outline btn-sm" id="logoutBtn">Logout</button>
            </div>
            <?php else: ?>
            <div class="auth-buttons">
                <button class="btn btn-outline" id="loginBtn">Login</button>
                <button class="btn btn-primary" id="registerBtn">Register</button>
            </div>
            <?php endif; ?>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="container">
            <h1>Community Issue Reporting Platform</h1>
            <p>Report community problems like bad roads, water leakage, waste disposal, and broken street lights. Track the status of reported issues and help make our community better.</p>
            <div>
                <a href="#report" class="btn btn-primary" style="margin-right: 10px;">Report an Issue</a>
                <a href="#issues" class="btn btn-outline">View Reported Issues</a>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features" id="features">
        <div class="container">
            <h2 class="section-title">Key Features</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <h3>User Registration & Login</h3>
                    <p>Secure user accounts to track your reports and receive updates on issue resolution.</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-flag"></i>
                    </div>
                    <h3>Issue Reporting</h3>
                    <p>Easy-to-use form to report community problems with all necessary details.</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-image"></i>
                    </div>
                    <h3>Image Upload</h3>
                    <p>Upload images to provide visual evidence of the reported issues.</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <h3>Status Tracking</h3>
                    <p>Track the status of your reports (pending/resolved) in real-time.</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-tachometer-alt"></i>
                    </div>
                    <h3>Admin Dashboard</h3>
                    <p>Authorities can monitor and manage reported issues efficiently.</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-database"></i>
                    </div>
                    <h3>Secure Database</h3>
                    <p>All data stored securely using PHP and MySQL with parameterized queries.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Issues Section -->
    <section class="issues" id="issues">
        <div class="container">
            <h2 class="section-title">Recently Reported Issues</h2>
            
            <div class="issue-filters">
                <button class="filter-btn active" data-filter="all">All Issues</button>
                <button class="filter-btn" data-filter="pending">Pending</button>
                <button class="filter-btn" data-filter="in_progress">In Progress</button>
                <button class="filter-btn" data-filter="resolved">Resolved</button>
                <button class="filter-btn" data-filter="roads">Road Problems</button>
                <button class="filter-btn" data-filter="water">Water Issues</button>
            </div>
            
            <div class="issues-list" id="issuesList">
                <!-- Issues will be loaded here via JavaScript -->
                <div style="text-align: center; grid-column: 1/-1; padding: 2rem;">
                    <i class="fas fa-spinner fa-spin" style="font-size: 2rem; color: var(--secondary);"></i>
                    <p>Loading issues...</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Report Issue Section -->
    <section class="report-issue" id="report">
        <div class="container">
            <h2 class="section-title">Report a Community Issue</h2>
            
            <div class="report-form">
                <?php if(!isset($_SESSION['user_id'])): ?>
                <div class="alert alert-info" style="background-color: #d1ecf1; color: #0c5460; border: 1px solid #bee5eb; padding: 1rem; border-radius: 4px; margin-bottom: 1rem;">
                    <i class="fas fa-info-circle"></i> Please <a href="#" id="loginPromptBtn">login</a> to report an issue.
                </div>
                <?php endif; ?>
                
                <form id="issueForm" <?php if(!isset($_SESSION['user_id'])) echo 'style="display:none;"'; ?>>
                    <div class="form-group">
                        <label for="issueTitle">Issue Title</label>
                        <input type="text" id="issueTitle" class="form-control" placeholder="e.g., Broken Street Light on Main Street" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="issueCategory">Category</label>
                        <select id="issueCategory" class="form-control" required>
                            <option value="">Select a category</option>
                            <option value="roads">Road Problems</option>
                            <option value="water">Water Leakage</option>
                            <option value="waste">Waste Disposal</option>
                            <option value="lights">Street Lights</option>
                            <option value="parks">Parks & Public Spaces</option>
                            <option value="other">Other Issues</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="issueLocation">Location</label>
                        <input type="text" id="issueLocation" class="form-control" placeholder="e.g., Near Community Center, Sector 5" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="issueDescription">Description</label>
                        <textarea id="issueDescription" class="form-control" placeholder="Please provide a detailed description of the issue..." required></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="issueImage">Upload Image (Optional)</label>
                        <div class="file-upload" id="fileUploadArea">
                            <i class="fas fa-cloud-upload-alt" style="font-size: 2rem; margin-bottom: 1rem; color: var(--secondary);"></i>
                            <p>Click to upload or drag and drop</p>
                            <p style="font-size: 0.9rem; color: var(--gray);">PNG, JPG up to 5MB</p>
                            <input type="file" id="issueImage" accept="image/*" style="display: none;">
                        </div>
                        <div id="fileName" style="margin-top: 0.5rem; font-size: 0.9rem;"></div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary" style="width: 100%; padding: 1rem; font-size: 1.1rem;">
                        <i class="fas fa-paper-plane"></i> Submit Report
                    </button>
                </form>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <h3>CommunityCare</h3>
                    <p>A platform to report and track community issues, making our neighborhoods better places to live.</p>
                    <div style="margin-top: 1rem;">
                        <a href="#" style="margin-right: 1rem; font-size: 1.2rem;"><i class="fab fa-facebook"></i></a>
                        <a href="#" style="margin-right: 1rem; font-size: 1.2rem;"><i class="fab fa-twitter"></i></a>
                        <a href="#" style="font-size: 1.2rem;"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                
                <div class="footer-column">
                    <h3>Quick Links</h3>
                    <ul class="footer-links">
                        <li><a href="#home">Home</a></li>
                        <li><a href="#report">Report Issue</a></li>
                        <li><a href="#issues">View Issues</a></li>
                        <li><a href="#features">Features</a></li>
                    </ul>
                </div>
                
                <div class="footer-column">
                    <h3>Contact</h3>
                    <ul class="footer-links">
                        <li><i class="fas fa-envelope"></i> support@communitycare.org</li>
                        <li><i class="fas fa-phone"></i> +1 (555) 123-4567</li>
                        <li><i class="fas fa-map-marker-alt"></i> 123 Community St, City, State</li>
                    </ul>
                </div>
            </div>
            
            <div class="copyright">
                <p>&copy; 2023 CommunityCare. All rights reserved. | Developed with HTML, CSS, JavaScript, PHP & MySQL</p>
            </div>
        </div>
    </footer>

    <!-- Login Modal -->
    <div class="modal" id="loginModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Login to Your Account</h2>
                <button class="close-modal" id="closeLoginModal">&times;</button>
            </div>
            <div id="loginAlert" style="display: none;"></div>
            <form id="loginForm">
                <div class="form-group">
                    <label for="loginEmail">Email Address</label>
                    <input type="email" id="loginEmail" class="form-control" placeholder="Enter your email" required>
                </div>
                
                <div class="form-group">
                    <label for="loginPassword">Password</label>
                    <input type="password" id="loginPassword" class="form-control" placeholder="Enter your password" required>
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%;">Login</button>
                
                <p style="text-align: center; margin-top: 1rem;">
                    Don't have an account? <a href="#" id="showRegisterModalLink">Register here</a>
                </p>
            </form>
        </div>
    </div>

    <!-- Register Modal -->
    <div class="modal" id="registerModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Create an Account</h2>
                <button class="close-modal" id="closeRegisterModal">&times;</button>
            </div>
            <div id="registerAlert" style="display: none;"></div>
            <form id="registerForm">
                <div class="form-group">
                    <label for="registerName">Full Name</label>
                    <input type="text" id="registerName" class="form-control" placeholder="Enter your full name" required>
                </div>
                
                <div class="form-group">
                    <label for="registerEmail">Email Address</label>
                    <input type="email" id="registerEmail" class="form-control" placeholder="Enter your email" required>
                </div>
                
                <div class="form-group">
                    <label for="registerPassword">Password</label>
                    <input type="password" id="registerPassword" class="form-control" placeholder="Create a password" required>
                </div>
                
                <div class="form-group">
                    <label for="registerConfirmPassword">Confirm Password</label>
                    <input type="password" id="registerConfirmPassword" class="form-control" placeholder="Confirm your password" required>
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%;">Register</button>
                
                <p style="text-align: center; margin-top: 1rem;">
                    Already have an account? <a href="#" id="showLoginModalLink">Login here</a>
                </p>
            </form>
        </div>
    </div>

    <script>
        // API Base URL
        const API_BASE = 'api/';

        // DOM Elements
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const mainNav = document.getElementById('mainNav');
        const loginBtn = document.getElementById('loginBtn');
        const registerBtn = document.getElementById('registerBtn');
        const loginPromptBtn = document.getElementById('loginPromptBtn');
        const logoutBtn = document.getElementById('logoutBtn');
        const loginModal = document.getElementById('loginModal');
        const registerModal = document.getElementById('registerModal');
        const closeLoginModal = document.getElementById('closeLoginModal');
        const closeRegisterModal = document.getElementById('closeRegisterModal');
        const showRegisterModalLink = document.getElementById('showRegisterModalLink');
        const showLoginModalLink = document.getElementById('showLoginModalLink');
        const filterBtns = document.querySelectorAll('.filter-btn');
        const issuesList = document.getElementById('issuesList');
        const issueForm = document.getElementById('issueForm');
        const fileUploadArea = document.getElementById('fileUploadArea');
        const issueImage = document.getElementById('issueImage');
        const fileName = document.getElementById('fileName');
        
        // Mobile menu toggle
        if (mobileMenuBtn) {
            mobileMenuBtn.addEventListener('click', () => {
                mainNav.classList.toggle('active');
            });
        }
        
        // Modal functions
        if (loginBtn) {
            loginBtn.addEventListener('click', () => {
                loginModal.style.display = 'flex';
            });
        }
        
        if (loginPromptBtn) {
            loginPromptBtn.addEventListener('click', (e) => {
                e.preventDefault();
                loginModal.style.display = 'flex';
            });
        }
        
        if (registerBtn) {
            registerBtn.addEventListener('click', () => {
                registerModal.style.display = 'flex';
            });
        }
        
        if (closeLoginModal) {
            closeLoginModal.addEventListener('click', () => {
                loginModal.style.display = 'none';
            });
        }
        
        if (closeRegisterModal) {
            closeRegisterModal.addEventListener('click', () => {
                registerModal.style.display = 'none';
            });
        }
        
        if (showRegisterModalLink) {
            showRegisterModalLink.addEventListener('click', (e) => {
                e.preventDefault();
                loginModal.style.display = 'none';
                registerModal.style.display = 'flex';
            });
        }
        
        if (showLoginModalLink) {
            showLoginModalLink.addEventListener('click', (e) => {
                e.preventDefault();
                registerModal.style.display = 'none';
                loginModal.style.display = 'flex';
            });
        }
        
        // Close modals when clicking outside
        window.addEventListener('click', (e) => {
            if (e.target === loginModal) {
                loginModal.style.display = 'none';
            }
            if (e.target === registerModal) {
                registerModal.style.display = 'none';
            }
        });

        // Login form submission
        document.getElementById('loginForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const email = document.getElementById('loginEmail').value;
            const password = document.getElementById('loginPassword').value;
            
            try {
                const response = await fetch(`${API_BASE}auth.php?action=login`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ email, password })
                });
                
                const data = await response.json();
                const alertDiv = document.getElementById('loginAlert');
                
                if (data.success) {
                    alertDiv.className = 'alert alert-success';
                    alertDiv.innerHTML = data.message;
                    alertDiv.style.display = 'block';
                    
                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);
                } else {
                    alertDiv.className = 'alert alert-danger';
                    alertDiv.innerHTML = data.message;
                    alertDiv.style.display = 'block';
                }
            } catch (error) {
                console.error('Login failed:', error);
                const alertDiv = document.getElementById('loginAlert');
                alertDiv.className = 'alert alert-danger';
                alertDiv.innerHTML = 'Login failed. Please try again.';
                alertDiv.style.display = 'block';
            }
        });

        // Register form submission
        document.getElementById('registerForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const password = document.getElementById('registerPassword').value;
            const confirmPassword = document.getElementById('registerConfirmPassword').value;
            
            if (password !== confirmPassword) {
                const alertDiv = document.getElementById('registerAlert');
                alertDiv.className = 'alert alert-danger';
                alertDiv.innerHTML = 'Passwords do not match!';
                alertDiv.style.display = 'block';
                return;
            }
            
            const userData = {
                full_name: document.getElementById('registerName').value,
                email: document.getElementById('registerEmail').value,
                password: password,
                role: 'user'
            };
            
            try {
                const response = await fetch(`${API_BASE}auth.php?action=register`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(userData)
                });
                
                const data = await response.json();
                const alertDiv = document.getElementById('registerAlert');
                
                if (data.success) {
                    alertDiv.className = 'alert alert-success';
                    alertDiv.innerHTML = data.message;
                    alertDiv.style.display = 'block';
                    
                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);
                } else {
                    alertDiv.className = 'alert alert-danger';
                    alertDiv.innerHTML = data.message;
                    alertDiv.style.display = 'block';
                }
            } catch (error) {
                console.error('Registration failed:', error);
                const alertDiv = document.getElementById('registerAlert');
                alertDiv.className = 'alert alert-danger';
                alertDiv.innerHTML = 'Registration failed. Please try again.';
                alertDiv.style.display = 'block';
            }
        });

        // Logout
        if (logoutBtn) {
            logoutBtn.addEventListener('click', async () => {
                try {
                    const response = await fetch(`${API_BASE}auth.php?action=logout`, {
                        method: 'POST'
                    });
                    
                    const data = await response.json();
                    
                    if (data.success) {
                        window.location.reload();
                    }
                } catch (error) {
                    console.error('Logout failed:', error);
                }
            });
        }

        // Load issues from database
        async function loadIssues(filter = 'all') {
            try {
                let url = `${API_BASE}issues.php?action=all`;
                if (filter !== 'all') {
                    if (filter === 'pending' || filter === 'in_progress' || filter === 'resolved') {
                        url += `&status=${filter}`;
                    } else {
                        url += `&category=${filter}`;
                    }
                }
                
                const response = await fetch(url);
                const data = await response.json();
                
                if (data.success) {
                    displayIssues(data.issues);
                } else {
                    issuesList.innerHTML = '<p style="text-align: center; grid-column: 1/-1; padding: 2rem;">Failed to load issues.</p>';
                }
            } catch (error) {
                console.error('Failed to load issues:', error);
                issuesList.innerHTML = '<p style="text-align: center; grid-column: 1/-1; padding: 2rem;">Error loading issues. Please try again.</p>';
            }
        }

        // Display issues
        function displayIssues(issues) {
            issuesList.innerHTML = '';
            
            if (issues.length === 0) {
                issuesList.innerHTML = '<p style="text-align: center; grid-column: 1/-1; padding: 2rem;">No issues found.</p>';
                return;
            }
            
            issues.forEach(issue => {
                const issueCard = document.createElement('div');
                issueCard.className = 'issue-card';
                issueCard.onclick = () => window.location.href = `issue-details.php?id=${issue.id}`;
                
                const statusClass = `status-${issue.status}`;
                const statusText = issue.status.replace('_', ' ').charAt(0).toUpperCase() + issue.status.slice(1).replace('_', ' ');
                
                const categoryNames = {
                    roads: 'Road Problems',
                    water: 'Water Issues',
                    waste: 'Waste Disposal',
                    lights: 'Street Lights',
                    parks: 'Parks & Public Spaces',
                    other: 'Other Issues'
                };
                
                const imagePath = issue.image_path ? issue.image_path : 'https://images.unsplash.com/photo-1542221769-6fe74e0e6b6f?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80';
                
                issueCard.innerHTML = `
                    <img src="${imagePath}" alt="${issue.title}" class="issue-img">
                    <div class="issue-content">
                        <h3 class="issue-title">${issue.title}</h3>
                        <div class="issue-meta">
                            <span><i class="fas fa-map-marker-alt"></i> ${issue.location}</span>
                            <span><i class="far fa-calendar"></i> ${new Date(issue.created_at).toLocaleDateString()}</span>
                        </div>
                        <p>${issue.description.substring(0, 100)}${issue.description.length > 100 ? '...' : ''}</p>
                        <div style="display: flex; justify-content: space-between; margin-top: 1rem;">
                            <span style="background-color: #e8f4fc; color: #3498db; padding: 0.3rem 0.8rem; border-radius: 30px; font-size: 0.8rem;">${categoryNames[issue.category] || issue.category}</span>
                            <span class="issue-status ${statusClass}">${statusText}</span>
                        </div>
                    </div>
                `;
                
                issuesList.appendChild(issueCard);
            });
        }

        // Initialize filter buttons
        filterBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                filterBtns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                loadIssues(btn.getAttribute('data-filter'));
            });
        });

        // File upload handling
        if (fileUploadArea) {
            fileUploadArea.addEventListener('click', () => {
                issueImage.click();
            });
        }
        
        if (issueImage) {
            issueImage.addEventListener('change', () => {
                if (issueImage.files.length > 0) {
                    fileName.textContent = `Selected file: ${issueImage.files[0].name}`;
                    fileUploadArea.innerHTML = `
                        <i class="fas fa-check-circle" style="font-size: 2rem; margin-bottom: 1rem; color: var(--success);"></i>
                        <p>File selected: ${issueImage.files[0].name}</p>
                        <p style="font-size: 0.9rem; color: var(--gray);">Click to change</p>
                        <input type="file" id="issueImage" accept="image/*" style="display: none;">
                    `;
                    
                    document.getElementById('fileUploadArea').addEventListener('click', () => {
                        document.getElementById('issueImage').click();
                    });
                }
            });
        }

        // Issue form submission
        if (issueForm) {
            issueForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                
                const formData = new FormData();
                formData.append('title', document.getElementById('issueTitle').value);
                formData.append('category', document.getElementById('issueCategory').value);
                formData.append('location', document.getElementById('issueLocation').value);
                formData.append('description', document.getElementById('issueDescription').value);
                
                const imageFile = document.getElementById('issueImage').files[0];
                if (imageFile) {
                    formData.append('image', imageFile);
                }
                
                try {
                    const response = await fetch(`${API_BASE}issues.php?action=create`, {
                        method: 'POST',
                        body: formData
                    });
                    
                    const data = await response.json();
                    
                    if (data.success) {
                        alert('Issue reported successfully!');
                        issueForm.reset();
                        fileName.textContent = '';
                        fileUploadArea.innerHTML = `
                            <i class="fas fa-cloud-upload-alt" style="font-size: 2rem; margin-bottom: 1rem; color: var(--secondary);"></i>
                            <p>Click to upload or drag and drop</p>
                            <p style="font-size: 0.9rem; color: var(--gray);">PNG, JPG up to 5MB</p>
                            <input type="file" id="issueImage" accept="image/*" style="display: none;">
                        `;
                        loadIssues();
                    } else {
                        alert(data.message || 'Failed to report issue');
                    }
                } catch (error) {
                    console.error('Failed to submit issue:', error);
                    alert('Failed to submit issue. Please try again.');
                }
            });
        }

        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                
                const targetId = this.getAttribute('href');
                if (targetId === '#') return;
                
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 80,
                        behavior: 'smooth'
                    });
                    
                    if (window.innerWidth <= 768) {
                        mainNav.classList.remove('active');
                    }
                }
            });
        });

        // Load issues on page load
        loadIssues();
    </script>
</body>
</html>