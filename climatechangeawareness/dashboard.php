<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - ClimateAware</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/dashboard.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div id="navbar-placeholder"></div>

    <main>
        <div class="dashboard-container">
            <div class="dashboard-header">
                <h1>Welcome back, <span id="user-name">Climate Champion</span>!</h1>
                <p>Here's your environmental impact summary</p>
            </div>

            <div class="stats-grid">
                <div class="stat-card">
                    <i class="fas fa-leaf"></i>
                    <div class="stat-number" id="carbon-saved">0</div>
                    <div class="stat-label">kg CO₂ Saved</div>
                    <div class="stat-trend positive">+12% this month</div>
                </div>
                <div class="stat-card">
                    <i class="fas fa-tree"></i>
                    <div class="stat-number" id="trees-planted">0</div>
                    <div class="stat-label">Trees Equivalent</div>
                    <div class="stat-trend positive">+5 this month</div>
                </div>
                <div class="stat-card">
                    <i class="fas fa-calendar-week"></i>
                    <div class="stat-number" id="streak-days">0</div>
                    <div class="stat-label">Day Streak</div>
                    <div class="stat-trend">Keep it up!</div>
                </div>
                <div class="stat-card">
                    <i class="fas fa-trophy"></i>
                    <div class="stat-number" id="badges-count">0</div>
                    <div class="stat-label">Badges Earned</div>
                    <div class="stat-trend positive">Level 2</div>
                </div>
            </div>

            <div class="dashboard-grid">
                <div class="dashboard-card">
                    <div class="card-header">
                        <h3>Carbon Footprint Trend</h3>
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <canvas id="footprint-chart"></canvas>
                </div>

                <div class="dashboard-card">
                    <div class="card-header">
                        <h3>Recent Activities</h3>
                        <a href="tracker.html" class="view-all">View All →</a>
                    </div>
                    <div class="activity-list" id="activity-list">
                        <div class="activity-item">
                            <i class="fas fa-bicycle"></i>
                            <div class="activity-details">
                                <p>Biked to work instead of driving</p>
                                <small>2 days ago</small>
                            </div>
                            <div class="activity-impact">-5kg CO₂</div>
                        </div>
                        <div class="activity-item">
                            <i class="fas fa-trash-alt"></i>
                            <div class="activity-details">
                                <p>Recycled plastic waste</p>
                                <small>3 days ago</small>
                            </div>
                            <div class="activity-impact">+10 points</div>
                        </div>
                    </div>
                </div>

                <div class="dashboard-card">
                    <div class="card-header">
                        <h3>Achievements</h3>
                        <i class="fas fa-medal"></i>
                    </div>
                    <div class="badges-grid" id="badges-grid">
                        <div class="badge locked">
                            <i class="fas fa-seedling"></i>
                            <span>Green Starter</span>
                        </div>
                        <div class="badge locked">
                            <i class="fas fa-tree"></i>
                            <span>Tree Planter</span>
                        </div>
                    </div>
                </div>

                <div class="dashboard-card">
                    <div class="card-header">
                        <h3>Recommended Actions</h3>
                        <i class="fas fa-lightbulb"></i>
                    </div>
                    <div class="recommendations">
                        <div class="rec-item">
                            <input type="checkbox" id="rec1">
                            <label for="rec1">Reduce meat consumption this week</label>
                            <span class="rec-impact">-15kg CO₂</span>
                        </div>
                        <div class="rec-item">
                            <input type="checkbox" id="rec2">
                            <label for="rec2">Use public transportation</label>
                            <span class="rec-impact">-8kg CO₂</span>
                        </div>
                        <div class="rec-item">
                            <input type="checkbox" id="rec3">
                            <label for="rec3">Plant a tree in your community</label>
                            <span class="rec-impact">+1 tree</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <div id="footer-placeholder"></div>

    <script src="js/main.js"></script>
    <script src="js/tracker.js"></script>
    <script>
        loadComponent('navbar');
        loadComponent('footer');
        initDashboard();
        loadDashboardData();
    </script>
</body>
</html>