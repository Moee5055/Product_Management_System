<?php session_start();
if (isset($_SESSION['login_status']) == false) header("location: /pages/login.php") ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Dashboard - Guitar House</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="/public/css/customer_dashboard.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>

    </style>
</head>

<body>
    <div class="container">
        <header class="header">
            <div class="header-content">
                <div class="header-text">
                    <h1>Welcome Back, Aayusha</h1>
                    <p>Discover amazing guitars and gear at Guitar House</p>
                </div>
            </div>
            <div class="customer-badge">
                <i class="fas fa-heart"></i>
                Valued Customer
            </div>
        </header>

        <div class="dashboard-grid">
            <div class="main-content">
                <div class="welcome-card">
                    <h2 class="welcome-title">Your Musical Journey Continues</h2>
                    <p class="welcome-text">
                        Welcome to your personal dashboard at Guitar House! Here you can track your orders,
                        manage your wishlist, and discover new instruments that match your style.
                        Whether you're a beginner or a seasoned musician, we're here to help you find
                        the perfect guitar for your musical journey.
                    </p>
                    <div class="stats-grid">
                        <div class="stat-item">
                            <div class="stat-value">3</div>
                            <div class="stat-label">Orders Placed</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-value">12</div>
                            <div class="stat-label">Wishlist Items</div>
                        </div>
                    </div>
                </div>

                <div class="recent-activity">
                    <h3 class="section-title">
                        <i class="fas fa-clock"></i>
                        Recent Activity
                    </h3>
                    <div class="activity-item">
                        <div class="activity-icon">
                            <i class="fas fa-heart"></i>
                        </div>
                        <div class="activity-content">
                            <h4>Added to Wishlist</h4>
                            <p>Fender Player Stratocaster - 2 days ago</p>
                        </div>
                    </div>
                    <div class="activity-item">
                        <div class="activity-icon">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                        <div class="activity-content">
                            <h4>Order Placed</h4>
                            <p>Guitar Pick Set - 1 week ago</p>
                        </div>
                    </div>
                    <div class="activity-item">
                        <div class="activity-icon">
                            <i class="fas fa-star"></i>
                        </div>
                        <div class="activity-content">
                            <h4>Review Submitted</h4>
                            <p>Acoustic Guitar Strings - 2 weeks ago</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="sidebar">
                <div class="stats-card">
                    <h3 class="section-title">
                        <i class="fas fa-chart-pie"></i>
                        Your Stats
                    </h3>
                    <div class="stats-grid">
                        <div class="stat-item">
                            <div class="stat-value">$1,247</div>
                            <div class="stat-label">Total Spent</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-value">4.9</div>
                            <div class="stat-label">Avg Rating Given</div>
                        </div>
                    </div>
                </div>

                <div class="quick-links">
                    <h3 class="section-title">
                        <i class="fas fa-bolt"></i>
                        Quick Links
                    </h3>
                    <a href="#" class="link-item">
                        <div class="link-icon">
                            <i class="fas fa-search"></i>
                        </div>
                        <span class="link-text">Browse Guitars</span>
                    </a>
                    <a href="#" class="link-item">
                        <div class="link-icon">
                            <i class="fas fa-heart"></i>
                        </div>
                        <span class="link-text">My Wishlist</span>
                    </a>
                    <a href="#" class="link-item">
                        <div class="link-icon">
                            <i class="fas fa-box"></i>
                        </div>
                        <span class="link-text">Order History</span>
                    </a>
                    <a href="#" class="link-item">
                        <div class="link-icon">
                            <i class="fas fa-user-cog"></i>
                        </div>
                        <span class="link-text">Account Settings</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>

</html>