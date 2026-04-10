<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carbon Footprint Tracker - ClimateAware</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --green: #2ECC71;
            --blue: #3498DB;
            --black: #121212;
            --white: #FFFFFF;
            --accent: #27AE60;
            --gray: #1E1E1E;
            --dark-gray: #2C2C2C;
        }

        body {
            font-family: 'Segoe UI', 'Poppins', 'Roboto', sans-serif;
            background-color: var(--black);
            color: var(--white);
            line-height: 1.6;
        }

        /* Navbar */
        .navbar {
            background: rgba(18, 18, 18, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 2px solid var(--green);
            padding: 1rem 2rem;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .nav-container {
            max-width: 1300px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--green);
            text-decoration: none;
        }

        .logo i {
            margin-right: 8px;
        }

        .nav-links {
            display: flex;
            gap: 1.5rem;
            flex-wrap: wrap;
        }

        .nav-links a {
            color: var(--white);
            text-decoration: none;
            transition: color 0.3s;
            font-weight: 500;
        }

        .nav-links a:hover, .nav-links a.active {
            color: var(--green);
        }

        /* Page Header */
        .page-header {
            text-align: center;
            padding: 2rem 2rem;
            background: linear-gradient(135deg, rgba(46, 204, 113, 0.1), rgba(52, 152, 219, 0.1));
        }

        .page-header h1 {
            font-size: 2rem;
            margin-bottom: 0.5rem;
            color: var(--green);
        }

        .page-header p {
            opacity: 0.8;
        }

        /* Tracker Container */
        .tracker-container {
            max-width: 1300px;
            margin: 0 auto;
            padding: 2rem;
        }

        /* Stats Cards */
        .tracker-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .tracker-card {
            background: var(--gray);
            border-radius: 20px;
            padding: 1.5rem;
            text-align: center;
            border: 1px solid rgba(46, 204, 113, 0.3);
        }

        .tracker-card h3 {
            margin-bottom: 1rem;
            color: var(--green);
        }

        .impact-number {
            font-size: 3rem;
            font-weight: 700;
            color: var(--green);
        }

        .impact-unit {
            font-size: 0.9rem;
            opacity: 0.7;
        }

        .progress-bar {
            background: var(--dark-gray);
            border-radius: 30px;
            height: 20px;
            overflow: hidden;
            margin: 1rem 0;
        }

        .progress-fill {
            background: var(--green);
            height: 100%;
            border-radius: 30px;
            transition: width 0.5s ease;
            width: 0%;
        }

        .progress-text {
            font-size: 0.9rem;
            opacity: 0.8;
        }

        /* Activity Buttons */
        .tracker-form {
            background: var(--gray);
            border-radius: 20px;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        .tracker-form h3 {
            margin-bottom: 1rem;
            color: var(--green);
        }

        .activity-buttons {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }

        .activity-btn {
            background: rgba(46, 204, 113, 0.1);
            border: 2px solid rgba(46, 204, 113, 0.3);
            border-radius: 16px;
            padding: 1rem;
            cursor: pointer;
            transition: all 0.3s;
            color: var(--white);
            text-align: center;
        }

        .activity-btn:hover {
            background: var(--green);
            color: var(--black);
            transform: translateY(-3px);
        }

        .activity-btn i {
            font-size: 1.5rem;
            display: block;
            margin-bottom: 8px;
        }

        .activity-btn span {
            display: block;
            font-weight: 500;
        }

        .activity-btn small {
            display: block;
            font-size: 0.75rem;
            opacity: 0.8;
        }

        /* History and Chart Grid */
        .tracker-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 1.5rem;
        }

        .tracker-history, .tracker-chart {
            background: var(--gray);
            border-radius: 20px;
            padding: 1.5rem;
        }

        .tracker-history h3, .tracker-chart h3 {
            margin-bottom: 1rem;
            color: var(--green);
        }

        .activity-history-list {
            max-height: 300px;
            overflow-y: auto;
        }

        .history-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.8rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            transition: background 0.2s;
        }

        .history-item:hover {
            background: rgba(46, 204, 113, 0.1);
        }

        .history-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .history-info i {
            font-size: 1.2rem;
            color: var(--green);
            width: 30px;
        }

        .history-details p {
            font-weight: 500;
        }

        .history-details small {
            font-size: 0.7rem;
            opacity: 0.6;
        }

        .history-impact {
            color: var(--green);
            font-weight: 600;
        }

        .empty-history {
            text-align: center;
            padding: 2rem;
            opacity: 0.6;
        }

        .empty-history i {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: var(--green);
        }

        /* Toast Notification */
        .toast {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: var(--green);
            color: var(--black);
            padding: 12px 20px;
            border-radius: 40px;
            display: flex;
            align-items: center;
            gap: 10px;
            z-index: 10000;
            animation: slideIn 0.3s ease;
            font-weight: 500;
        }

        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        /* Reset Button */
        .reset-btn {
            background: transparent;
            border: 1px solid #E74C3C;
            color: #E74C3C;
            padding: 8px 16px;
            border-radius: 30px;
            cursor: pointer;
            margin-top: 1rem;
            transition: all 0.3s;
        }

        .reset-btn:hover {
            background: #E74C3C;
            color: white;
        }

        /* Footer */
        .footer {
            background: var(--gray);
            padding: 2rem;
            text-align: center;
            border-top: 1px solid rgba(46, 204, 113, 0.3);
            margin-top: 2rem;
        }

        @media (max-width: 768px) {
            .tracker-grid {
                grid-template-columns: 1fr;
            }
            .activity-buttons {
                grid-template-columns: repeat(2, 1fr);
            }
            .tracker-container {
                padding: 1rem;
            }
        }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="nav-container">
        <a href="#" class="logo"><i class="fas fa-leaf"></i> ClimateAware</a>
        <div class="nav-links">
            <a href="#">Home</a>
            <a href="#">Alerts</a>
            <a href="#">Reports</a>
            <a href="#" class="active">Tracker</a>
            <a href="#">AI Assistant</a>
        </div>
    </div>
</nav>

<div class="page-header">
    <h1><i class="fas fa-chart-line"></i> Carbon Footprint Tracker</h1>
    <p>Log your daily activities and see your environmental impact</p>
</div>

<div class="tracker-container">
    <!-- Stats Cards -->
    <div class="tracker-stats">
        <div class="tracker-card">
            <h3><i class="fas fa-calendar-day"></i> Today's Impact</h3>
            <div class="impact-number" id="todayImpact">0</div>
            <div class="impact-unit">kg CO₂ saved</div>
        </div>
        <div class="tracker-card">
            <h3><i class="fas fa-chart-simple"></i> Weekly Goal</h3>
            <div class="progress-bar">
                <div class="progress-fill" id="weeklyProgress"></div>
            </div>
            <div class="progress-text" id="weeklyText">0 / 50 kg CO₂</div>
        </div>
        <div class="tracker-card">
            <h3><i class="fas fa-tree"></i> Total Trees Saved</h3>
            <div class="impact-number" id="totalTrees">0</div>
            <div class="impact-unit">trees equivalent (50kg CO₂ = 1 tree)</div>
        </div>
    </div>

    <!-- Activity Buttons -->
    <div class="tracker-form">
        <h3><i class="fas fa-plus-circle"></i> Log an Activity</h3>
        <div class="activity-buttons">
            <button class="activity-btn" data-type="bike" data-saving="5" data-name="Bike instead of Car">
                <i class="fas fa-bicycle"></i>
                <span>Bike instead of Car</span>
                <small>-5kg CO₂</small>
            </button>
            <button class="activity-btn" data-type="recycle" data-saving="3" data-name="Recycled Waste">
                <i class="fas fa-recycle"></i>
                <span>Recycled Waste</span>
                <small>-3kg CO₂</small>
            </button>
            <button class="activity-btn" data-type="plant" data-saving="10" data-name="Planted a Tree">
                <i class="fas fa-tree"></i>
                <span>Planted a Tree</span>
                <small>-10kg CO₂</small>
            </button>
            <button class="activity-btn" data-type="meat" data-saving="8" data-name="Meat-Free Day">
                <i class="fas fa-utensils"></i>
                <span>Meat-Free Day</span>
                <small>-8kg CO₂</small>
            </button>
            <button class="activity-btn" data-type="public" data-saving="4" data-name="Used Public Transit">
                <i class="fas fa-bus"></i>
                <span>Used Public Transit</span>
                <small>-4kg CO₂</small>
            </button>
            <button class="activity-btn" data-type="led" data-saving="2" data-name="Switched to LED">
                <i class="fas fa-lightbulb"></i>
                <span>Switched to LED</span>
                <small>-2kg CO₂</small>
            </button>
            <button class="activity-btn" data-type="shower" data-saving="1.5" data-name="Shortened Shower">
                <i class="fas fa-shower"></i>
                <span>Shortened Shower</span>
                <small>-1.5kg CO₂</small>
            </button>
            <button class="activity-btn" data-type="compost" data-saving="2.5" data-name="Composted Waste">
                <i class="fas fa-seedling"></i>
                <span>Composted Waste</span>
                <small>-2.5kg CO₂</small>
            </button>
        </div>
        <button class="reset-btn" id="resetBtn"><i class="fas fa-trash-alt"></i> Reset All Data</button>
    </div>

    <!-- History and Chart -->
    <div class="tracker-grid">
        <div class="tracker-history">
            <h3><i class="fas fa-history"></i> Recent Activity</h3>
            <div id="activityHistory" class="activity-history-list">
                <div class="empty-history">
                    <i class="fas fa-clipboard-list"></i>
                    <p>No activities logged yet. Click any button above to start tracking your impact!</p>
                </div>
            </div>
        </div>
        <div class="tracker-chart">
            <h3><i class="fas fa-chart-line"></i> Weekly Impact Trend</h3>
            <canvas id="weeklyChart" style="max-height: 250px; width: 100%;"></canvas>
        </div>
    </div>
</div>

<footer class="footer">
    <p><i class="fas fa-globe"></i> Climate Awareness Hub — Track your impact, save the planet</p>
    <p style="font-size: 0.8rem; margin-top: 10px;">Every action counts! Keep logging to see your positive environmental impact grow.</p>
</footer>

<script>
    // ========== CARBON TRACKER APPLICATION ==========
    
    // Data structure
    let activities = [];
    let weeklyData = [0, 0, 0, 0, 0, 0, 0]; // Sun-Sat
    let weeklyChart = null;
    
    // Activity icons mapping
    const activityIcons = {
        'bike': 'fa-bicycle',
        'recycle': 'fa-recycle',
        'plant': 'fa-tree',
        'meat': 'fa-utensils',
        'public': 'fa-bus',
        'led': 'fa-lightbulb',
        'shower': 'fa-shower',
        'compost': 'fa-seedling'
    };
    
    // Load data from localStorage
    function loadData() {
        const savedActivities = localStorage.getItem('climate_activities');
        const savedWeekly = localStorage.getItem('climate_weekly_data');
        
        if (savedActivities) {
            activities = JSON.parse(savedActivities);
        }
        
        if (savedWeekly) {
            weeklyData = JSON.parse(savedWeekly);
        } else {
            // Initialize weekly data with zeros
            weeklyData = [0, 0, 0, 0, 0, 0, 0];
        }
        
        // If no activities, reset weekly data to zeros
        if (activities.length === 0) {
            weeklyData = [0, 0, 0, 0, 0, 0, 0];
        } else {
            // Recalculate weekly data from activities
            recalculateWeeklyData();
        }
    }
    
    // Recalculate weekly data from activities
    function recalculateWeeklyData() {
        const newWeekly = [0, 0, 0, 0, 0, 0, 0];
        const now = new Date();
        const today = new Date(now.getFullYear(), now.getMonth(), now.getDate());
        
        activities.forEach(activity => {
            const activityDate = new Date(activity.date);
            const diffDays = Math.floor((today - activityDate) / (1000 * 60 * 60 * 24));
            
            if (diffDays >= 0 && diffDays < 7) {
                const dayIndex = activityDate.getDay(); // 0 = Sunday
                newWeekly[dayIndex] += activity.saving;
            }
        });
        
        weeklyData = newWeekly;
        saveWeeklyData();
    }
    
    // Save data to localStorage
    function saveActivities() {
        localStorage.setItem('climate_activities', JSON.stringify(activities));
    }
    
    function saveWeeklyData() {
        localStorage.setItem('climate_weekly_data', JSON.stringify(weeklyData));
    }
    
    // Get today's total impact
    function getTodayImpact() {
        const today = new Date().toDateString();
        let total = 0;
        activities.forEach(activity => {
            if (new Date(activity.date).toDateString() === today) {
                total += activity.saving;
            }
        });
        return total;
    }
    
    // Get total carbon saved all time
    function getTotalCarbonSaved() {
        return activities.reduce((sum, activity) => sum + activity.saving, 0);
    }
    
    // Get trees equivalent (50kg CO2 = 1 tree)
    function getTreesEquivalent() {
        const total = getTotalCarbonSaved();
        return Math.floor(total / 50);
    }
    
    // Get weekly total
    function getWeeklyTotal() {
        return weeklyData.reduce((sum, val) => sum + val, 0);
    }
    
    // Update UI
    function updateUI() {
        // Update today's impact
        const todayImpact = getTodayImpact();
        document.getElementById('todayImpact').textContent = todayImpact.toFixed(1);
        
        // Update weekly progress
        const weeklyTotal = getWeeklyTotal();
        const percent = Math.min((weeklyTotal / 50) * 100, 100);
        document.getElementById('weeklyProgress').style.width = percent + '%';
        document.getElementById('weeklyText').innerHTML = `${weeklyTotal.toFixed(1)} / 50 kg CO₂`;
        
        // Update trees saved
        const trees = getTreesEquivalent();
        document.getElementById('totalTrees').textContent = trees;
        
        // Update activity history
        updateActivityHistory();
        
        // Update chart
        updateChart();
    }
    
    // Update activity history display
    function updateActivityHistory() {
        const historyDiv = document.getElementById('activityHistory');
        
        if (activities.length === 0) {
            historyDiv.innerHTML = `
                <div class="empty-history">
                    <i class="fas fa-clipboard-list"></i>
                    <p>No activities logged yet. Click any button above to start tracking your impact!</p>
                </div>
            `;
            return;
        }
        
        // Show last 15 activities, newest first
        const recentActivities = [...activities].reverse().slice(0, 15);
        
        historyDiv.innerHTML = recentActivities.map(activity => `
            <div class="history-item">
                <div class="history-info">
                    <i class="fas ${activityIcons[activity.type] || 'fa-leaf'}"></i>
                    <div class="history-details">
                        <p>${activity.name}</p>
                        <small>${formatDate(activity.date)}</small>
                    </div>
                </div>
                <div class="history-impact">-${activity.saving} kg CO₂</div>
            </div>
        `).join('');
    }
    
    // Format date for display
    function formatDate(dateString) {
        const date = new Date(dateString);
        const now = new Date();
        const today = new Date(now.getFullYear(), now.getMonth(), now.getDate());
        const yesterday = new Date(today);
        yesterday.setDate(yesterday.getDate() - 1);
        
        if (date.toDateString() === today.toDateString()) {
            return 'Today, ' + date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
        } else if (date.toDateString() === yesterday.toDateString()) {
            return 'Yesterday, ' + date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
        } else {
            return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
        }
    }
    
    // Update weekly chart
    function updateChart() {
        const days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
        const chartData = weeklyData;
        
        if (weeklyChart) {
            weeklyChart.data.datasets[0].data = chartData;
            weeklyChart.update();
        } else {
            const ctx = document.getElementById('weeklyChart').getContext('2d');
            weeklyChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: days,
                    datasets: [{
                        label: 'CO₂ Saved (kg)',
                        data: chartData,
                        backgroundColor: '#2ECC71',
                        borderRadius: 8,
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: {
                            labels: { color: '#FFFFFF' }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return `CO₂ Saved: ${context.raw} kg`;
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            ticks: { color: '#FFFFFF' },
                            grid: { color: 'rgba(255,255,255,0.1)' },
                            title: {
                                display: true,
                                text: 'Kilograms of CO₂',
                                color: '#FFFFFF'
                            }
                        },
                        x: {
                            ticks: { color: '#FFFFFF', rotate: 45 },
                            grid: { color: 'rgba(255,255,255,0.1)' }
                        }
                    }
                }
            });
        }
    }
    
    // Add new activity
    function addActivity(type, name, saving) {
        const activity = {
            id: Date.now(),
            type: type,
            name: name,
            saving: saving,
            date: new Date().toISOString()
        };
        
        activities.unshift(activity);
        saveActivities();
        
        // Update weekly data
        const today = new Date();
        const dayIndex = today.getDay();
        weeklyData[dayIndex] += saving;
        saveWeeklyData();
        
        // Update UI
        updateUI();
        
        // Show success message
        showToast(`+${saving} kg CO₂ saved! Great job on ${name.toLowerCase()}!`);
    }
    
    // Reset all data
    function resetAllData() {
        if (confirm('Are you sure you want to reset ALL your tracking data? This cannot be undone.')) {
            activities = [];
            weeklyData = [0, 0, 0, 0, 0, 0, 0];
            saveActivities();
            saveWeeklyData();
            updateUI();
            showToast('All data has been reset. Start fresh on your climate journey!');
        }
    }
    
    // Show toast notification
    function showToast(message) {
        const existingToast = document.querySelector('.toast');
        if (existingToast) existingToast.remove();
        
        const toast = document.createElement('div');
        toast.className = 'toast';
        toast.innerHTML = `<i class="fas fa-check-circle"></i> ${message}`;
        document.body.appendChild(toast);
        
        setTimeout(() => {
            toast.remove();
        }, 3000);
    }
    
    // Initialize event listeners
    function initEventListeners() {
        // Activity buttons
        document.querySelectorAll('.activity-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                const type = btn.getAttribute('data-type');
                const saving = parseFloat(btn.getAttribute('data-saving'));
                const name = btn.getAttribute('data-name');
                addActivity(type, name, saving);
            });
        });
        
        // Reset button
        document.getElementById('resetBtn').addEventListener('click', resetAllData);
    }
    
    // Initialize the application
    function init() {
        loadData();
        initEventListeners();
        updateUI();
    }
    
    // Start the app
    init();
</script>
</body>
</html>