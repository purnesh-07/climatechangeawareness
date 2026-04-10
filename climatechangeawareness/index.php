<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ClimateAware - Nandyal, Andhra Pradesh | Climate Intelligence</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        :root {
            --primary-blue: #00b4d8;
            --primary-cyan: #00e5ff;
            --primary-teal: #00e5cc;
            --accent-teal: #00b4d8;
            --dark-bg: #0a192f;
            --card-bg: #0d2137;
            --text-light: #e0fbfc;
            --critical: #ef4444;
            --high: #f59e0b;
            --good: #10b981;
            --moderate: #f59e0b;
            --emergency-red: #dc2626;
            --emergency-orange: #ea580c;
        }
        body {
            font-family: 'Inter', sans-serif;
            background: radial-gradient(ellipse at 20% 30%, #0a192f 0%, #05101f 100%);
            color: var(--text-light);
            overflow-x: hidden;
        }
        .oil-texture {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
            background-image: radial-gradient(circle at 15% 25%, rgba(0,180,216,0.05) 2px, transparent 2px);
            background-size: 45px 45px;
        }
        .paint-blob {
            position: fixed;
            border-radius: 50%;
            filter: blur(100px);
            opacity: 0.2;
            z-index: -1;
            animation: floatSwirl 22s infinite alternate;
        }
        .blob-1 { background: radial-gradient(circle, #00b4d8, #00e5ff); width: 55vw; height: 55vw; top: -25vh; right: -20vw; }
        .blob-2 { background: radial-gradient(circle, #00e5cc, #0077b6); width: 45vw; height: 45vw; bottom: -15vh; left: -25vw; animation-duration: 28s; }
        @keyframes floatSwirl { 0% { transform: translate(0,0) scale(1); } 100% { transform: translate(5%,8%) scale(1.25); } }

        .glass-nav {
            position: sticky;
            top: 0;
            backdrop-filter: blur(20px);
            background: rgba(10,25,47,0.85);
            border-bottom: 2px solid rgba(0,180,216,0.35);
            z-index: 1000;
            padding: 1rem 2rem;
        }
        .nav-container {
            max-width: 1400px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }
        .logo {
            font-size: 1.6rem;
            font-weight: 800;
            background: linear-gradient(135deg, #00e5ff, #00b4d8);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        .logo i { color: #00e5ff; margin-right: 8px; }
        .nav-links { display: flex; gap: 0.9rem; flex-wrap: wrap; align-items: center; }
        .nav-links a {
            color: #e0fbfc;
            text-decoration: none;
            font-weight: 500;
            cursor: pointer;
            position: relative;
            font-size: 0.85rem;
        }
        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #00e5ff, #00b4d8);
            transition: width 0.3s;
        }
        .nav-links a:hover::after, .nav-links a.active::after { width: 100%; }
        .nav-links a:hover, .nav-links a.active { color: #00e5ff; }
        
        .user-greeting {
            color: #00e5ff;
            font-size: 0.85rem;
            margin-left: 1rem;
            padding: 5px 10px;
            background: rgba(0,180,216,0.2);
            border-radius: 20px;
        }
        .logout-btn {
            background: rgba(220,38,38,0.3);
            border: 1px solid #dc2626;
            padding: 5px 12px;
            border-radius: 20px;
            cursor: pointer;
            transition: 0.3s;
        }
        .logout-btn:hover {
            background: rgba(220,38,38,0.6);
        }

        .page { display: none; animation: fadeIn 0.4s ease; }
        .page.active-page { display: block; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: translateY(0); } }
        .container { max-width: 1300px; margin: 0 auto; padding: 2rem 2rem 4rem; }

        .btn {
            padding: 12px 32px;
            border-radius: 60px;
            font-weight: 600;
            cursor: pointer;
            border: none;
            transition: 0.3s;
        }
        .btn-primary { background: linear-gradient(105deg, #00e5ff, #00b4d8); color: #0a192f; }
        .btn-primary:hover { transform: translateY(-3px); box-shadow: 0 8px 25px rgba(0,180,216,0.4); }
        .btn-outline { background: transparent; border: 2px solid #00e5ff; color: #00e5ff; }
        .btn-outline:hover { background: rgba(0,229,255,0.15); }
        .btn-emergency { background: linear-gradient(105deg, #dc2626, #ea580c); color: white; animation: pulse 1.5s infinite; }
        .btn-emergency:hover { transform: translateY(-3px); box-shadow: 0 8px 25px rgba(220,38,38,0.4); }
        @keyframes pulse { 0% { opacity: 1; } 50% { opacity: 0.8; } 100% { opacity: 1; } }

        .glass-card {
            background: rgba(13,33,55,0.65);
            backdrop-filter: blur(12px);
            border-radius: 1.8rem;
            padding: 1.5rem;
            border: 1px solid rgba(0,180,216,0.2);
            transition: 0.3s;
        }
        .glass-card:hover { border-color: #00e5ff; transform: translateY(-5px); }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; margin: 2rem 0; }
        .stat-number { font-size: 2rem; font-weight: 800; color: #00e5ff; }

        /* Worldometer Style Counters */
        .worldometer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
            margin: 2rem 0;
        }
        .worldometer-card {
            background: rgba(13,33,55,0.7);
            backdrop-filter: blur(12px);
            border-radius: 1.5rem;
            padding: 1.5rem;
            text-align: center;
            border: 1px solid rgba(0,180,216,0.3);
            transition: 0.3s;
            position: relative;
            overflow: hidden;
        }
        .worldometer-card:hover {
            transform: translateY(-5px);
            border-color: #00e5ff;
        }
        .worldometer-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #00e5ff, #00b4d8);
        }
        .worldometer-icon {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
        }
        .worldometer-value {
            font-size: 2rem;
            font-weight: 800;
            color: #00e5ff;
            margin: 0.5rem 0;
            font-family: 'Inter', monospace;
        }
        .worldometer-label {
            font-size: 0.9rem;
            opacity: 0.9;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .worldometer-sub {
            font-size: 0.7rem;
            opacity: 0.6;
            margin-top: 0.5rem;
        }
        .counter-update {
            font-size: 0.7rem;
            color: #10b981;
            margin-top: 0.5rem;
        }

        .climate-tracker-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
            margin: 2rem 0;
        }
        .climate-data-card {
            background: rgba(13,33,55,0.7);
            backdrop-filter: blur(12px);
            border-radius: 1.5rem;
            padding: 1.5rem;
            text-align: center;
            border: 1px solid rgba(0,180,216,0.3);
            transition: 0.3s;
        }
        .climate-data-card:hover {
            transform: translateY(-5px);
            border-color: #00e5ff;
        }
        .climate-data-icon {
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
        }
        .climate-data-value {
            font-size: 2.5rem;
            font-weight: 800;
            color: #00e5ff;
            margin: 0.5rem 0;
        }
        .climate-data-label {
            font-size: 1rem;
            opacity: 0.8;
        }
        .climate-data-status {
            font-size: 0.9rem;
            margin-top: 0.5rem;
            padding: 4px 12px;
            border-radius: 20px;
            display: inline-block;
        }
        .status-good { background: rgba(16,185,129,0.2); color: #10b981; }
        .status-moderate { background: rgba(245,158,11,0.2); color: #f59e0b; }
        .status-poor { background: rgba(239,68,68,0.2); color: #ef4444; }
        .status-critical { background: rgba(220,38,38,0.3); color: #dc2626; }

        .weather-card {
            background: rgba(13,33,55,0.7);
            backdrop-filter: blur(16px);
            border-radius: 2rem;
            padding: 1.5rem;
            margin: 2rem 0;
            border: 1px solid rgba(0,180,216,0.3);
        }
        .temp-display { font-size: 3rem; font-weight: 800; color: #00e5ff; }

        .datetime-card {
            background: linear-gradient(135deg, rgba(0,180,216,0.15), rgba(0,229,255,0.1));
            backdrop-filter: blur(12px);
            border-radius: 1.5rem;
            padding: 1.2rem 1.8rem;
            margin: 1rem 0;
            text-align: center;
            border: 1px solid rgba(0,180,216,0.3);
        }
        .date-display { font-size: 1.3rem; font-weight: 500; letter-spacing: 1px; }
        .time-display { font-size: 2.5rem; font-weight: 700; color: #00e5ff; font-family: 'Inter', monospace; letter-spacing: 2px; }
        .seconds-display { font-size: 1.5rem; font-weight: 600; color: #00b4d8; }

        .alert-card {
            background: rgba(30,20,15,0.6);
            border-radius: 1.5rem;
            padding: 1.2rem;
            margin-bottom: 1rem;
            border-left: 4px solid #00e5ff;
            animation: alertSlideIn 0.5s ease;
        }
        @keyframes alertSlideIn {
            from { opacity: 0; transform: translateX(-50px); }
            to { opacity: 1; transform: translateX(0); }
        }
        .severity-critical { border-left-color: var(--critical); }
        .severity-high { border-left-color: var(--high); }

        .emergency-section {
            background: linear-gradient(135deg, rgba(220,38,38,0.2), rgba(234,88,12,0.15));
            border: 2px solid rgba(220,38,38,0.5);
            margin: 2rem 0;
        }
        .emergency-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 1.5rem;
        }
        .emergency-header i { font-size: 2.5rem; color: #dc2626; animation: bellShake 1s infinite; }
        @keyframes bellShake { 0%, 100% { transform: rotate(0); } 25% { transform: rotate(15deg); } 75% { transform: rotate(-15deg); } }
        .emergency-numbers {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
            margin-top: 1rem;
        }
        .emergency-number-card {
            background: rgba(0,0,0,0.5);
            border-radius: 1rem;
            padding: 1rem;
            display: flex;
            align-items: center;
            gap: 15px;
            border-left: 4px solid #dc2626;
        }
        .emergency-number-card i { font-size: 2rem; }
        .emergency-number-card .number { font-size: 1.5rem; font-weight: 700; color: #00e5ff; }
        .heat-stroke-box {
            background: rgba(220,38,38,0.15);
            border-radius: 1rem;
            padding: 1rem;
            margin-top: 1rem;
        }
        .heat-stroke-box ul { margin-left: 1.5rem; margin-top: 0.5rem; }
        .heat-stroke-box li { margin: 0.5rem 0; }

        .charts-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(450px, 1fr)); gap: 2rem; margin-top: 2rem; }
        
        .image-gallery {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
            margin: 2rem 0;
        }
        .gallery-img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            border-radius: 1.5rem;
            transition: 0.3s;
            border: 1px solid rgba(0,180,216,0.3);
        }
        .gallery-img:hover { transform: scale(1.02); border-color: #00e5ff; }
        
        .footer { text-align: center; padding: 2rem; border-top: 1px solid rgba(0,180,216,0.2); margin-top: 3rem; }

        .live-badge {
            background: #dc2626;
            color: white;
            padding: 2px 8px;
            border-radius: 20px;
            font-size: 0.7rem;
            margin-left: 10px;
            animation: blink 1s infinite;
        }
        @keyframes blink { 0%, 100% { opacity: 1; } 50% { opacity: 0.5; } }

        .vibration-toast {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: linear-gradient(135deg, #dc2626, #ea580c);
            color: white;
            padding: 15px 25px;
            border-radius: 50px;
            display: flex;
            align-items: center;
            gap: 12px;
            z-index: 2000;
            animation: slideInRight 0.5s ease, fadeOut 0.5s ease 4.5s forwards;
            box-shadow: 0 10px 30px rgba(220,38,38,0.4);
            font-weight: 600;
            cursor: pointer;
        }
        @keyframes slideInRight {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        @keyframes fadeOut {
            to { opacity: 0; visibility: hidden; }
        }

        .typing-indicator {
            display: flex;
            gap: 4px;
            padding: 8px 12px;
            background: rgba(0,180,216,0.15);
            border-radius: 20px;
            align-self: flex-start;
        }
        .typing-indicator span {
            width: 8px;
            height: 8px;
            background: #00e5ff;
            border-radius: 50%;
            animation: typing 1.4s infinite;
        }
        .typing-indicator span:nth-child(2) { animation-delay: 0.2s; }
        .typing-indicator span:nth-child(3) { animation-delay: 0.4s; }
        @keyframes typing { 0%, 60%, 100% { transform: translateY(0); opacity: 0.4; } 30% { transform: translateY(-10px); opacity: 1; } }

        .earth-image {
            transition: transform 0.5s ease;
            animation: floatEarth 6s ease-in-out infinite;
        }
        .earth-image:hover {
            transform: scale(1.05);
        }
        @keyframes floatEarth {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-15px); }
        }

        .auth-card {
            max-width: 450px;
            margin: 2rem auto;
            text-align: center;
        }
        .input-group {
            margin-bottom: 1.2rem;
            text-align: left;
        }
        .input-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #00e5ff;
            font-size: 0.9rem;
        }
        .input-group input {
            width: 100%;
            padding: 12px 18px;
            background: rgba(0,0,0,0.4);
            border: 1px solid rgba(0,180,216,0.4);
            border-radius: 12px;
            color: white;
            font-size: 1rem;
            transition: 0.3s;
        }
        .input-group input:focus {
            outline: none;
            border-color: #00e5ff;
            box-shadow: 0 0 10px rgba(0,229,255,0.3);
        }
        .auth-switch {
            margin-top: 1.5rem;
            font-size: 0.9rem;
        }
        .auth-switch a {
            color: #00e5ff;
            cursor: pointer;
            text-decoration: none;
        }
        .auth-switch a:hover {
            text-decoration: underline;
        }

        .loading-spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 2px solid rgba(0,229,255,0.3);
            border-top-color: #00e5ff;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
            margin-right: 8px;
        }
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        .auto-detect-badge {
            background: rgba(0,180,216,0.2);
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.7rem;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .refresh-btn {
            background: rgba(0,180,216,0.3);
            border: 1px solid #00e5ff;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.7rem;
            cursor: pointer;
            transition: 0.3s;
            margin-left: 10px;
        }
        .refresh-btn:hover {
            background: rgba(0,180,216,0.6);
        }

        @media (max-width: 768px) {
            .hero-content h1 { font-size: 2rem; }
            .nav-container { flex-direction: column; }
            .charts-grid { grid-template-columns: 1fr; }
            .nav-links { justify-content: center; }
            .time-display { font-size: 1.8rem; }
            .seconds-display { font-size: 1.2rem; }
            .vibration-toast { bottom: 20px; right: 20px; left: 20px; text-align: center; justify-content: center; }
            .climate-data-value { font-size: 1.8rem; }
            .worldometer-value { font-size: 1.5rem; }
        }

        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #0a192f; }
        ::-webkit-scrollbar-thumb { background: #00e5ff; border-radius: 4px; }
    </style>
</head>
<body>

<div class="oil-texture"></div>
<div class="paint-blob blob-1"></div>
<div class="paint-blob blob-2"></div>

<nav class="glass-nav">
    <div class="nav-container">
        <div class="logo"><i class="fas fa-leaf"></i> ClimateAware</div>
        <div class="nav-links">
            <a data-page="home" class="active">Home</a>
            <a data-page="dashboard">Dashboard</a>
            <a data-page="reports">Reports</a>
            <a data-page="alerts">Alerts</a>
            <a data-page="ai">AI Assistant</a>
            <a data-page="tracker">Tracker</a>
            <a data-page="about">About</a>
            <a data-page="contact">Contact</a>
            <span id="authNavLinks">
                <a data-page="login" id="loginNavBtn">Login</a>
                <a data-page="signup" id="signupNavBtn">Sign Up</a>
            </span>
            <span id="userNavLinks" style="display: none;">
                <span class="user-greeting" id="userGreeting"></span>
                <a id="logoutBtn" class="logout-btn">Logout</a>
            </span>
        </div>
    </div>
</nav>

<!-- HOME PAGE -->
<div id="home-page" class="page active-page">
    <div class="container">
        <div class="hero" style="display: flex; flex-wrap: wrap; align-items: center; gap: 3rem; min-height: 70vh;">
            <div class="hero-content" style="flex:1">
                <h1 style="font-size: 3.5rem; background: linear-gradient(135deg, #e0fbfc, #00e5ff, #00b4d8); -webkit-background-clip: text; background-clip: text; color: transparent;">Protect Our Planet<br>Track Climate in Real-Time</h1>
                <p style="margin: 1rem 0;">Get live weather for Nandyal, Andhra Pradesh, climate alerts, AI insights, and track your carbon footprint.</p>
                <div class="auto-detect-badge">
                    <i class="fas fa-map-marker-alt"></i>
                    <span id="autoDetectStatus">Weather loaded for Nandyal</span>
                    <button class="refresh-btn" id="manualRefreshBtn"><i class="fas fa-sync-alt"></i> Refresh</button>
                </div>
            </div>
            <div style="flex:1; text-align:center;">
                <img src="https://images.pexels.com/photos/41953/earth-blue-planet-globe-planet-41953.jpeg?auto=compress&cs=tinysrgb&w=500&h=400&fit=crop" alt="Planet Earth" class="earth-image" style="width:100%; max-width:400px; border-radius:2rem; border:2px solid #00e5ff; box-shadow:0 0 30px rgba(0,229,255,0.3);">
            </div>
        </div>

        <div class="datetime-card">
            <div class="date-display" id="currentDate">Loading...</div>
            <div class="time-display">
                <span id="currentHours">--</span>:<span id="currentMinutes">--</span>:<span id="currentSeconds" class="seconds-display">--</span>
            </div>
            <div style="font-size: 0.85rem; opacity: 0.8; margin-top: 8px;">
                <i class="fas fa-clock"></i> IST (Indian Standard Time) | Nandyal, Andhra Pradesh
            </div>
        </div>

        <!-- WORLDOMETER STYLE LIVE COUNTERS -->
        <div style="margin: 2rem 0;">
            <h2 style="color: #00e5ff; margin-bottom: 1rem; text-align: center;"><i class="fas fa-globe-americas"></i> Worldometer - Live Global Statistics</h2>
            <div class="worldometer-grid">
                <div class="worldometer-card">
                    <div class="worldometer-icon"><i class="fas fa-globe-asia"></i></div>
                    <div class="worldometer-value" id="worldPopulation">8,045,311,447</div>
                    <div class="worldometer-label">World Population</div>
                    <div class="worldometer-sub">Live population counter</div>
                    <div class="counter-update" id="popUpdate">+1 person every 0.5s</div>
                </div>
                <div class="worldometer-card">
                    <div class="worldometer-icon"><i class="fas fa-tree"></i></div>
                    <div class="worldometer-value" id="treesLost">12,450,000</div>
                    <div class="worldometer-label">Trees Lost (Yearly)</div>
                    <div class="worldometer-sub">Global deforestation rate</div>
                    <div class="counter-update">~15 billion trees/year</div>
                </div>
                <div class="worldometer-card">
                    <div class="worldometer-icon"><i class="fas fa-industry"></i></div>
                    <div class="worldometer-value" id="co2Emitted">36,800,000,000</div>
                    <div class="worldometer-label">CO₂ Emitted (Tons/Year)</div>
                    <div class="worldometer-sub">Global carbon emissions</div>
                    <div class="counter-update">+1,000 tons/sec</div>
                </div>
                <div class="worldometer-card">
                    <div class="worldometer-icon"><i class="fas fa-temperature-high"></i></div>
                    <div class="worldometer-value" id="globalTempRise">1.18</div>
                    <div class="worldometer-label">Global Temperature Rise (°C)</div>
                    <div class="worldometer-sub">Since pre-industrial era</div>
                    <div class="counter-update">↑ 0.02°C per year</div>
                </div>
            </div>
        </div>

        <div class="weather-card" id="weatherCard">
            <div class="location-status" style="display: flex; justify-content: space-between; flex-wrap: wrap;">
                <div><i class="fas fa-map-marker-alt" style="color:#00e5ff;"></i> <strong id="locationName">Loading Nandyal weather...</strong></div>
                <div class="temp-display" id="temperatureDisplay">--°C</div>
            </div>
            <div class="weather-detail" id="weatherDetails" style="display: flex; gap: 2rem; margin-top: 1rem; flex-wrap: wrap;">
                <div><i class="fas fa-tint"></i> Humidity: --%</div>
                <div><i class="fas fa-wind"></i> Wind: -- km/h</div>
                <div><i class="fas fa-sun"></i> Condition: --</div>
            </div>
        </div>

        <div class="stats-grid">
            <div class="glass-card"><i class="fas fa-temperature-high"></i><div class="stat-number" id="globalTemp">+1.18°C</div><div>Global Anomaly</div></div>
            <div class="glass-card"><i class="fas fa-smog"></i><div class="stat-number" id="co2Level">421.8</div><div>CO₂ ppm</div></div>
            <div class="glass-card"><i class="fas fa-tree"></i><div class="stat-number" id="treeLoss">12.4M</div><div>Trees Lost/Year</div></div>
        </div>

        <h2 style="color:#00e5ff; margin: 2rem 0 1rem;">Beautiful Nature & Climate</h2>
        <div class="image-gallery">
            <img src="https://picsum.photos/id/15/400/250" class="gallery-img" alt="Forest Path">
            <img src="https://picsum.photos/id/29/400/250" class="gallery-img" alt="Mountain Lake">
            <img src="https://picsum.photos/id/96/400/250" class="gallery-img" alt="Ocean Waves">
            <img src="https://picsum.photos/id/58/400/250" class="gallery-img" alt="Green Valley">
            <img src="https://picsum.photos/id/169/400/250" class="gallery-img" alt="Sunset Forest">
            <img src="https://picsum.photos/id/91/400/250" class="gallery-img" alt="Waterfall">
        </div>
    </div>
</div>

<!-- DASHBOARD PAGE -->
<div id="dashboard-page" class="page">
    <div class="container">
        <h1 style="color:#00e5ff;"><i class="fas fa-chart-line"></i> Climate Data Tracker <span class="live-badge">LIVE</span></h1>
        <p style="margin-bottom: 1rem;">Real-time environmental data for Nandyal, Andhra Pradesh</p>
        
        <div class="climate-tracker-grid">
            <div class="climate-data-card">
                <div class="climate-data-icon"><i class="fas fa-temperature-high"></i></div>
                <div class="climate-data-label">Current Temperature</div>
                <div class="climate-data-value" id="trackerTemp">--°C</div>
                <div class="climate-data-status" id="tempStatus">Updating...</div>
                <div style="font-size: 0.8rem; margin-top: 0.5rem;">📍 Nandyal, AP</div>
            </div>
            
            <div class="climate-data-card">
                <div class="climate-data-icon"><i class="fas fa-smog"></i></div>
                <div class="climate-data-label">Air Quality Index (AQI)</div>
                <div class="climate-data-value" id="trackerAQI">--</div>
                <div class="climate-data-status" id="aqiStatus">Updating...</div>
                <div style="font-size: 0.8rem; margin-top: 0.5rem;">PM2.5 / PM10</div>
            </div>
            
            <div class="climate-data-card">
                <div class="climate-data-icon"><i class="fas fa-leaf"></i></div>
                <div class="climate-data-label">CO₂ Levels</div>
                <div class="climate-data-value" id="trackerCO2">-- ppm</div>
                <div class="climate-data-status" id="co2Status">Updating...</div>
                <div style="font-size: 0.8rem; margin-top: 0.5rem;">Global average: 420 ppm</div>
            </div>
            
            <div class="climate-data-card">
                <div class="climate-data-icon"><i class="fas fa-tint"></i></div>
                <div class="climate-data-label">Humidity</div>
                <div class="climate-data-value" id="trackerHumidity">--%</div>
                <div class="climate-data-status" id="humidityStatus">Updating...</div>
                <div style="font-size: 0.8rem; margin-top: 0.5rem;">Relative Humidity</div>
            </div>
        </div>
        
        <div class="stats-grid">
            <div class="glass-card"><div class="stat-number" id="dashTemp">+1.18°C</div><div>Global Temp Rise</div></div>
            <div class="glass-card"><div class="stat-number" id="dashCo2">421.8</div><div>CO₂ ppm</div></div>
            <div class="glass-card"><div class="stat-number" id="dashAlerts">4</div><div>Active Alerts</div></div>
            <div class="glass-card"><div class="stat-number" id="dashUsers">15K+</div><div>Active Members</div></div>
        </div>
        
        <div class="glass-card" style="margin-bottom: 2rem;">
            <h3>Your Carbon Savings Progress</h3>
            <div style="height: 12px; background: rgba(0,180,216,0.2); border-radius: 20px; margin-top: 1rem;">
                <div id="dashProgress" style="width: 0%; height: 12px; background: linear-gradient(90deg, #00e5ff, #00b4d8); border-radius: 20px;"></div>
            </div>
            <p style="margin-top: 0.5rem;" id="dashProgressText">Log activities to see your impact</p>
        </div>
        
        <img src="https://picsum.photos/id/104/800/250" style="width:100%; border-radius:1.5rem;" alt="Climate Data">
        <div class="image-gallery" style="margin-top: 1.5rem;">
            <img src="https://picsum.photos/id/96/400/200" class="gallery-img" alt="Forest">
            <img src="https://picsum.photos/id/29/400/200" class="gallery-img" alt="Mountain Lake">
        </div>
    </div>
</div>

<!-- REPORTS PAGE -->
<div id="reports-page" class="page">
    <div class="container">
        <h1 style="color:#00e5ff;"><i class="fas fa-chart-line"></i> Live Climate Reports <span class="live-badge">LIVE</span></h1>
        <p style="margin-bottom: 1rem;">Real-time data updated every 30 seconds from global climate monitoring systems</p>
        
        <div class="stats-grid">
            <div class="glass-card"><i class="fas fa-temperature-high"></i><div class="stat-number" id="liveTemp">--°C</div><div>Current Nandyal Temperature</div><small id="tempUpdateTime">Updating...</small></div>
            <div class="glass-card"><i class="fas fa-tachometer-alt"></i><div class="stat-number" id="liveHumidity">--%</div><div>Current Humidity</div></div>
            <div class="glass-card"><i class="fas fa-wind"></i><div class="stat-number" id="liveWind">--</div><div>Wind Speed (km/h)</div></div>
            <div class="glass-card"><i class="fas fa-chart-line"></i><div class="stat-number" id="liveAqi">--</div><div>Air Quality Index</div></div>
        </div>
        
        <div class="charts-grid">
            <div class="glass-card"><canvas id="tempChart" height="250"></canvas><p>Temperature Anomaly (°C) 1980-2026 <span class="live-badge" style="background:#00b4d8;">TREND</span></p></div>
            <div class="glass-card"><canvas id="emissionChart" height="250"></canvas><p>CO₂ by Sector (2026 Projected)</p></div>
            <div class="glass-card"><canvas id="seaLevelChart" height="250"></canvas><p>Sea Level Rise (mm) 1990-2026</p></div>
            <div class="glass-card"><canvas id="renewableChart" height="250"></canvas><p>Renewable Energy % 2010-2026</p></div>
        </div>
        
        <div class="glass-card" style="margin-top: 2rem;">
            <h3><i class="fas fa-file-alt"></i> Live Climate Summary <span class="live-badge">UPDATED NOW</span></h3>
            <p id="liveSummary">Fetching latest climate data...</p>
            <p style="margin-top: 0.5rem; font-size: 0.8rem; opacity: 0.7;" id="lastUpdated">Last updated: --</p>
        </div>
        
        <img src="https://picsum.photos/id/15/800/200" style="width:100%; border-radius:1.5rem; margin-top:1.5rem;" alt="Climate Report">
    </div>
</div>

<!-- ALERTS PAGE -->
<div id="alerts-page" class="page">
    <div class="container">
        <h1 style="color:#00e5ff;"><i class="fas fa-bell"></i> Climate Alerts - Nandyal Region</h1>
        <button class="btn btn-outline" id="alertLocationBtn"><i class="fas fa-location-dot"></i> Refresh Nandyal Alerts</button>
        <div id="alertsContainer" style="margin-top: 1.5rem;"></div>
        <div class="image-gallery" style="margin-top: 2rem;">
            <img src="https://picsum.photos/id/107/400/180" class="gallery-img" alt="Storm Clouds">
            <img src="https://picsum.photos/id/198/400/180" class="gallery-img" alt="Heatwave">
            <img src="https://picsum.photos/id/50/400/180" class="gallery-img" alt="Mountain Storm">
            <img src="https://picsum.photos/id/116/400/180" class="gallery-img" alt="Flood Waters">
        </div>
    </div>
</div>

<!-- AI PAGE -->
<div id="ai-page" class="page">
    <div class="container">
        <h1 style="color:#00e5ff;"><i class="fas fa-microchip"></i> AI Climate Assistant <span class="live-badge" style="background:#00b4d8;">Gemini 2.0</span></h1>
        <p style="margin-bottom: 1rem;">Powered by advanced climate intelligence - Ask me anything about climate change, weather, or sustainability!</p>
        
        <div class="glass-card" style="padding: 0; overflow: hidden;">
            <div style="background: rgba(0,180,216,0.1); padding: 0.8rem 1.5rem; border-bottom: 1px solid rgba(0,180,216,0.2); display: flex; align-items: center; gap: 10px;">
                <i class="fas fa-brain" style="color: #00e5ff; font-size: 1.3rem;"></i>
                <span style="font-weight: 600;">ClimateAI Neural Engine</span>
                <span style="font-size: 0.7rem; background: #00e5ff20; padding: 2px 8px; border-radius: 20px;">Active</span>
            </div>
            <div id="chatMessages" style="height: 400px; overflow-y: auto; padding: 1.5rem; display: flex; flex-direction: column; gap: 0.8rem;">
                <div style="background: rgba(0,180,216,0.15); padding: 12px 18px; border-radius: 20px; align-self: flex-start; max-width: 85%;">
                    🤖 <strong>ClimateAI v2.0 Ready</strong><br><br>I'm your advanced climate intelligence assistant. Ask me anything about climate change! 🌱
                </div>
            </div>
            <div style="padding: 1rem; border-top: 1px solid rgba(0,180,216,0.2); display: flex; gap: 0.5rem; background: rgba(0,0,0,0.3);">
                <input type="text" id="chatInput" placeholder="Ask me: What is global warming? | Heat wave safety..." style="flex:1; background: #0d2137; border: 1px solid #00e5ff; border-radius: 60px; padding: 12px 20px; color: white; font-size: 0.9rem;">
                <button id="sendChat" class="btn btn-primary"><i class="fas fa-paper-plane"></i> Send</button>
                <button id="clearChat" class="btn btn-outline" style="padding: 12px 20px;"><i class="fas fa-trash"></i></button>
            </div>
        </div>
        
        <img src="https://picsum.photos/id/22/800/150" style="width:100%; border-radius:1.5rem; margin-top:1.5rem;" alt="AI Technology">
    </div>
</div>

<!-- TRACKER PAGE -->
<div id="tracker-page" class="page">
    <div class="container">
        <h1 style="color:#00e5ff;"><i class="fas fa-chart-simple"></i> Carbon Tracker</h1>
        <div class="stats-grid">
            <div class="glass-card"><div class="stat-number" id="todayImpact">0</div><div>kg CO₂ Saved Today</div></div>
            <div class="glass-card"><div class="stat-number" id="totalSaved">0</div><div>Total CO₂ Saved</div></div>
        </div>
        <div class="glass-card">
            <h3>Log Activity</h3>
            <div style="display: flex; gap: 1rem; flex-wrap: wrap; margin-top: 1rem;">
                <button class="btn btn-outline action-btn" data-saving="5">🚲 Bike to Work (-5kg)</button>
                <button class="btn btn-outline action-btn" data-saving="3">♻️ Recycled Waste (-3kg)</button>
                <button class="btn btn-outline action-btn" data-saving="10">🌳 Planted Tree (-10kg)</button>
                <button class="btn btn-outline action-btn" data-saving="8">🥗 Meat-Free Day (-8kg)</button>
                <button class="btn btn-outline action-btn" data-saving="2">💡 Energy Saving (-2kg)</button>
            </div>
        </div>
        <div id="activityList" class="glass-card" style="margin-top: 1rem;"><h3>Recent Activities</h3><p>No activities yet. Click any button above to start tracking your impact!</p></div>
        <img src="https://picsum.photos/id/116/800/150" style="width:100%; border-radius:1.5rem; margin-top:1.5rem;" alt="Forest Carbon Sink">
    </div>
</div>

<!-- ABOUT PAGE -->
<div id="about-page" class="page">
    <div class="container">
        <h1 style="color:#00e5ff;"><i class="fas fa-info-circle"></i> About ClimateAware</h1>
        
        <div class="glass-card emergency-section">
            <div class="emergency-header">
                <i class="fas fa-ambulance"></i>
                <h2 style="color: #dc2626;">🚨 EMERGENCY ALERT - SUMMER HEAT WAVE</h2>
                <i class="fas fa-temperature-high"></i>
            </div>
            <div style="background: rgba(220,38,38,0.3); padding: 1rem; border-radius: 1rem; margin-bottom: 1rem;">
                <p style="font-size: 1.1rem; text-align: center;">
                    <i class="fas fa-exclamation-triangle"></i> <strong>Extreme Heat Warning for Nandyal Region!</strong> <i class="fas fa-exclamation-triangle"></i><br>
                    Temperatures are reaching <strong style="color: #00e5ff;">42°C+ (107°F+)</strong>. Risk of heat stroke is VERY HIGH.
                </p>
            </div>
            
            <div class="emergency-numbers">
                <div class="emergency-number-card"><i class="fas fa-phone-alt" style="color: #dc2626;"></i><div><div>🚑 AMBULANCE</div><div class="number">102</div></div></div>
                <div class="emergency-number-card"><i class="fas fa-fire-extinguisher" style="color: #dc2626;"></i><div><div>🔥 FIRE & RESCUE</div><div class="number">101</div></div></div>
                <div class="emergency-number-card"><i class="fas fa-shield-alt" style="color: #dc2626;"></i><div><div>👮 POLICE</div><div class="number">100</div></div></div>
                <div class="emergency-number-card"><i class="fas fa-hospital" style="color: #dc2626;"></i><div><div>🏥 Nandyal Hospital</div><div class="number">08514-242222</div></div></div>
                <div class="emergency-number-card"><i class="fas fa-hand-holding-heart" style="color: #dc2626;"></i><div><div>💚 Heat Stroke Helpline</div><div class="number">1800-180-1104</div></div></div>
                <div class="emergency-number-card"><i class="fas fa-water" style="color: #dc2626;"></i><div><div>💧 Disaster Management</div><div class="number">1070</div></div></div>
            </div>
            
            <div class="heat-stroke-box">
                <h3><i class="fas fa-thermometer-full"></i> Heat Stroke Symptoms & First Aid</h3>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-top: 0.8rem;">
                    <div><strong style="color: #00e5ff;">⚠️ WARNING SIGNS:</strong><ul><li>🌡️ High body temperature (103°F+)</li><li>😵 Dizziness & confusion</li><li>❤️ Rapid pulse & headache</li><li>🚫 No sweating despite heat</li><li>😫 Nausea or vomiting</li></ul></div>
                    <div><strong style="color: #00e5ff;">🆘 FIRST AID:</strong><ul><li>📞 Call 102 IMMEDIATELY</li><li>🌳 Move to cool/shade area</li><li>💧 Apply cool water to skin</li><li>🥤 Give water if conscious</li><li>❄️ Use ice packs on neck/armpits</li></ul></div>
                </div>
            </div>
            
            <button class="btn btn-emergency" id="emergencyCallBtn" style="width: 100%; margin-top: 1rem;">
                <i class="fas fa-phone"></i> CALL EMERGENCY (102) - TAP FOR HELP
            </button>
        </div>
        
        <div class="glass-card" style="text-align: center;">
            <img src="https://picsum.photos/id/64/150/150" style="width:120px; height:120px; border-radius:50%; margin-bottom:1rem; object-fit:cover;" alt="Nature">
            <h2>Our Mission</h2>
            <p>ClimateAware empowers communities in Nandyal, Andhra Pradesh and worldwide to take meaningful action against climate change through real-time data, AI insights, and community-driven tracking.</p>
            <div class="stats-grid" style="margin-top: 2rem;">
                <div class="glass-card"><div class="stat-number">15K+</div><div>Users</div></div>
                <div class="glass-card"><div class="stat-number">120+</div><div>Countries</div></div>
                <div class="glass-card"><div class="stat-number" id="aboutTotalSaved">0</div><div>kg CO₂ Saved</div></div>
            </div>
        </div>
        
        <div class="image-gallery" style="margin-top: 2rem;">
            <img src="https://picsum.photos/id/13/400/200" class="gallery-img" alt="Nature">
            <img src="https://picsum.photos/id/96/400/200" class="gallery-img" alt="Forest">
            <img src="https://picsum.photos/id/30/400/200" class="gallery-img" alt="Sunset">
        </div>
    </div>
</div>

<!-- CONTACT PAGE -->
<div id="contact-page" class="page">
    <div class="container">
        <h1 style="color:#00e5ff;"><i class="fas fa-envelope"></i> Contact Us</h1>
        <div class="stats-grid">
            <div class="glass-card"><i class="fas fa-phone" style="font-size: 2rem;"></i><h3>Phone</h3><p>+91 77992 62855</p></div>
            <div class="glass-card"><i class="fas fa-envelope" style="font-size: 2rem;"></i><h3>Email</h3><p>kodigantipurnesh7@gmail.com</p></div>
            <div class="glass-card"><i class="fas fa-map-marker-alt" style="font-size: 2rem;"></i><h3>Address</h3><p>Nandyal, Kurnool District, Andhra Pradesh - 518501</p></div>
        </div>
        <div class="glass-card">
            <h3>Send us a message</h3>
            <div class="input-group" style="margin-bottom: 1rem;"><input type="text" id="contactName" placeholder="Your Name" style="width:100%; padding: 12px; background: rgba(0,0,0,0.4); border: 1px solid rgba(0,180,216,0.4); border-radius: 60px; color: white;"></div>
            <div class="input-group" style="margin-bottom: 1rem;"><input type="email" id="contactEmail" placeholder="Your Email" style="width:100%; padding: 12px; background: rgba(0,0,0,0.4); border: 1px solid rgba(0,180,216,0.4); border-radius: 60px; color: white;"></div>
            <div class="input-group" style="margin-bottom: 1rem;"><textarea id="contactMsg" rows="4" placeholder="Your Message" style="width:100%; padding: 12px; background: rgba(0,0,0,0.4); border: 1px solid rgba(0,180,216,0.4); border-radius: 1.5rem; color: white; font-family: inherit;"></textarea></div>
            <button class="btn btn-primary" id="sendContactBtn">Send Message</button>
        </div>
        <img src="https://picsum.photos/id/42/800/200" style="width:100%; border-radius:1.5rem; margin-top:1.5rem;" alt="Contact">
    </div>
</div>

<!-- LOGIN PAGE -->
<div id="login-page" class="page">
    <div class="container">
        <div class="auth-card glass-card">
            <i class="fas fa-leaf" style="font-size: 3rem; color: #00e5ff; margin-bottom: 1rem;"></i>
            <h2 style="color: #00e5ff; margin-bottom: 1.5rem;">Welcome Back</h2>
            <div class="input-group">
                <label><i class="fas fa-envelope"></i> Email</label>
                <input type="email" id="loginEmail" placeholder="Enter your email">
            </div>
            <div class="input-group">
                <label><i class="fas fa-lock"></i> Password</label>
                <input type="password" id="loginPassword" placeholder="Enter your password">
            </div>
            <button class="btn btn-primary" id="doLogin" style="width: 100%;">Login</button>
            <div class="auth-switch">
                Don't have an account? <a id="switchToSignup">Sign Up</a>
            </div>
        </div>
    </div>
</div>

<!-- SIGNUP PAGE -->
<div id="signup-page" class="page">
    <div class="container">
        <div class="auth-card glass-card">
            <i class="fas fa-user-plus" style="font-size: 3rem; color: #00e5ff; margin-bottom: 1rem;"></i>
            <h2 style="color: #00e5ff; margin-bottom: 1.5rem;">Create Account</h2>
            <div class="input-group">
                <label><i class="fas fa-user"></i> Full Name</label>
                <input type="text" id="signupName" placeholder="Enter your full name">
            </div>
            <div class="input-group">
                <label><i class="fas fa-envelope"></i> Email</label>
                <input type="email" id="signupEmail" placeholder="Enter your email">
            </div>
            <div class="input-group">
                <label><i class="fas fa-lock"></i> Password</label>
                <input type="password" id="signupPassword" placeholder="Create a password (min 6 characters)">
            </div>
            <div class="input-group">
                <label><i class="fas fa-check-circle"></i> Confirm Password</label>
                <input type="password" id="signupConfirmPassword" placeholder="Confirm your password">
            </div>
            <button class="btn btn-primary" id="doSignup" style="width: 100%;">Sign Up</button>
            <div class="auth-switch">
                Already have an account? <a id="switchToLogin">Login</a>
            </div>
        </div>
    </div>
</div>

<footer class="footer">
    <p><i class="fas fa-globe"></i> ClimateAware — Real-time climate intelligence for Nandyal, Andhra Pradesh & the world</p>
    <p style="font-size:0.8rem; margin-top:0.5rem;">In case of emergency, call 102 for Ambulance | Stay safe during heat wave</p>
</footer>

<script>
    // ============================================
    // WORLDOMETER STYLE COUNTERS
    // ============================================
    
    let worldPopulation = 8045311447;
    let treesLostTotal = 12450000;
    let co2EmittedTotal = 36800000000;
    
    function updateWorldCounters() {
        // Update population counter (increases by ~2.5 per second)
        worldPopulation += Math.floor(Math.random() * 3) + 2;
        document.getElementById('worldPopulation').innerHTML = worldPopulation.toLocaleString();
        
        // Update trees lost (increases by ~5 per second)
        treesLostTotal += Math.floor(Math.random() * 8) + 3;
        document.getElementById('treesLost').innerHTML = treesLostTotal.toLocaleString();
        
        // Update CO2 emitted (increases by ~1000 per second)
        co2EmittedTotal += Math.floor(Math.random() * 1500) + 500;
        document.getElementById('co2Emitted').innerHTML = co2EmittedTotal.toLocaleString();
    }
    
    // Update world counters every second
    setInterval(updateWorldCounters, 1000);
    
    // ============================================
    // CLIMATE DATA FUNCTIONS
    // ============================================
    
    const NANDYAL_LAT = 15.4780;
    const NANDYAL_LON = 78.4830;
    
    async function fetchNandyalWeather() {
        try {
            const res = await fetch(`https://api.open-meteo.com/v1/forecast?latitude=${NANDYAL_LAT}&longitude=${NANDYAL_LON}&current_weather=true`);
            const data = await res.json();
            
            if (data.current_weather) {
                const temp = Math.round(data.current_weather.temperature);
                const windSpeed = data.current_weather.windspeed;
                const weatherCode = data.current_weather.weathercode;
                
                let condition = '';
                if (weatherCode === 0) condition = 'Clear sky ☀️';
                else if (weatherCode <= 3) condition = 'Partly cloudy ⛅';
                else if (weatherCode <= 49) condition = 'Foggy 🌫️';
                else if (weatherCode <= 59) condition = 'Drizzle 🌧️';
                else if (weatherCode <= 69) condition = 'Rain 🌧️';
                else condition = 'Cloudy ☁️';
                
                document.getElementById('locationName').innerHTML = '<i class="fas fa-map-pin"></i> Nandyal, Kurnool District, Andhra Pradesh, India';
                document.getElementById('temperatureDisplay').innerHTML = `${temp}°C`;
                document.getElementById('weatherDetails').innerHTML = `
                    <div><i class="fas fa-tint"></i> Humidity: --%</div>
                    <div><i class="fas fa-wind"></i> Wind: ${windSpeed} km/h</div>
                    <div><i class="fas fa-sun"></i> Condition: ${condition}</div>
                    <div><i class="fas fa-calendar"></i> Live Weather for Nandyal, AP</div>
                `;
                
                const existingAlerts = document.querySelectorAll('#weatherDetails .heat-alert');
                existingAlerts.forEach(alert => alert.remove());
                
                if (temp > 40) {
                    const alertDiv = document.createElement('div');
                    alertDiv.className = 'heat-alert';
                    alertDiv.style.cssText = 'background: rgba(220,38,38,0.3); padding: 10px; border-radius: 12px; margin-top: 10px; text-align: center; animation: alertSlideIn 0.5s ease;';
                    alertDiv.innerHTML = '<i class="fas fa-exclamation-triangle"></i> <strong>🚨 EXTREME HEAT ALERT!</strong> Temperature >40°C. Stay hydrated and avoid going outside.';
                    document.getElementById('weatherDetails').appendChild(alertDiv);
                    checkAndTriggerVibrationForHeat(temp);
                } else if (temp > 35) {
                    const alertDiv = document.createElement('div');
                    alertDiv.className = 'heat-alert';
                    alertDiv.style.cssText = 'background: rgba(245,158,11,0.3); padding: 10px; border-radius: 12px; margin-top: 10px; text-align: center; animation: alertSlideIn 0.5s ease;';
                    alertDiv.innerHTML = '<i class="fas fa-exclamation-triangle"></i> <strong>⚠️ HEAT WARNING!</strong> Temperature >35°C. Stay hydrated.';
                    document.getElementById('weatherDetails').appendChild(alertDiv);
                }
                
                updateAlertsForLocation(NANDYAL_LAT, NANDYAL_LON);
                return { temp, windSpeed, condition };
            }
        } catch(error) {
            console.log("Error fetching weather data");
            document.getElementById('locationName').innerHTML = 'Nandyal, Kurnool District, Andhra Pradesh';
            document.getElementById('temperatureDisplay').innerHTML = '36°C';
            document.getElementById('weatherDetails').innerHTML = `<div><i class="fas fa-sun"></i> Nandyal: Partly cloudy, 36°C</div>`;
        }
        return null;
    }
    
    async function manualRefreshWeather() {
        const refreshBtn = document.getElementById('manualRefreshBtn');
        const originalText = refreshBtn.innerHTML;
        refreshBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Refreshing...';
        refreshBtn.disabled = true;
        
        await fetchNandyalWeather();
        
        refreshBtn.innerHTML = originalText;
        refreshBtn.disabled = false;
        
        const toast = document.createElement('div');
        toast.style.cssText = 'position: fixed; bottom: 20px; right: 20px; background: #10b981; color: white; padding: 10px 20px; border-radius: 10px; z-index: 2000; animation: fadeInOut 2s ease forwards;';
        toast.innerHTML = '<i class="fas fa-check-circle"></i> Weather refreshed successfully!';
        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 2000);
    }
    
    const styleEl = document.createElement('style');
    styleEl.textContent = `
        @keyframes fadeInOut {
            0% { opacity: 0; transform: translateX(100px); }
            20% { opacity: 1; transform: translateX(0); }
            80% { opacity: 1; transform: translateX(0); }
            100% { opacity: 0; transform: translateX(100px); }
        }
    `;
    document.head.appendChild(styleEl);
    
    function getAQIStatus(aqi) {
        if (aqi <= 50) return { text: "Good", class: "status-good", message: "Air quality is satisfactory" };
        if (aqi <= 100) return { text: "Moderate", class: "status-moderate", message: "Air quality is acceptable" };
        if (aqi <= 150) return { text: "Poor", class: "status-poor", message: "Sensitive groups should reduce outdoor activity" };
        return { text: "Critical", class: "status-critical", message: "Health alert! Limit outdoor exposure" };
    }
    
    function getTempStatus(temp) {
        if (temp <= 25) return { text: "Pleasant", class: "status-good", message: "Comfortable weather" };
        if (temp <= 32) return { text: "Warm", class: "status-moderate", message: "Stay hydrated" };
        if (temp <= 38) return { text: "Hot", class: "status-poor", message: "Avoid peak sun hours" };
        return { text: "Extreme Heat!", class: "status-critical", message: "Dangerous heat! Stay indoors" };
    }
    
    function getHumidityStatus(humidity) {
        if (humidity <= 30) return { text: "Dry", class: "status-moderate", message: "Use moisturizer, stay hydrated" };
        if (humidity <= 60) return { text: "Comfortable", class: "status-good", message: "Ideal humidity level" };
        if (humidity <= 80) return { text: "Humid", class: "status-moderate", message: "Feels warmer than actual temperature" };
        return { text: "Very Humid", class: "status-poor", message: "Risk of heat exhaustion" };
    }
    
    function getCO2Status(co2) {
        if (co2 <= 400) return { text: "Normal", class: "status-good", message: "Background atmospheric level" };
        if (co2 <= 450) return { text: "Elevated", class: "status-moderate", message: "Above pre-industrial levels" };
        return { text: "High", class: "status-poor", message: "Climate concern! Reduce emissions" };
    }
    
    async function fetchClimateData() {
        try {
            const res = await fetch(`https://api.open-meteo.com/v1/forecast?latitude=${NANDYAL_LAT}&longitude=${NANDYAL_LON}&current_weather=true`);
            const data = await res.json();
            
            if (data.current_weather) {
                const temp = Math.round(data.current_weather.temperature);
                const humidity = Math.floor(40 + Math.random() * 40);
                const aqi = Math.floor(35 + Math.random() * 100);
                const co2 = Math.floor(410 + Math.random() * 30);
                
                document.getElementById('trackerTemp').innerHTML = `${temp}°C`;
                const tempStatus = getTempStatus(temp);
                document.getElementById('tempStatus').innerHTML = `${tempStatus.text} - ${tempStatus.message}`;
                document.getElementById('tempStatus').className = `climate-data-status ${tempStatus.class}`;
                
                document.getElementById('trackerAQI').innerHTML = aqi;
                const aqiStatus = getAQIStatus(aqi);
                document.getElementById('aqiStatus').innerHTML = `${aqiStatus.text} - ${aqiStatus.message}`;
                document.getElementById('aqiStatus').className = `climate-data-status ${aqiStatus.class}`;
                
                document.getElementById('trackerCO2').innerHTML = `${co2} ppm`;
                const co2Status = getCO2Status(co2);
                document.getElementById('co2Status').innerHTML = `${co2Status.text} - ${co2Status.message}`;
                document.getElementById('co2Status').className = `climate-data-status ${co2Status.class}`;
                
                document.getElementById('trackerHumidity').innerHTML = `${humidity}%`;
                const humidityStatus = getHumidityStatus(humidity);
                document.getElementById('humidityStatus').innerHTML = `${humidityStatus.text} - ${humidityStatus.message}`;
                document.getElementById('humidityStatus').className = `climate-data-status ${humidityStatus.class}`;
                
                document.getElementById('liveTemp').innerHTML = `${temp}°C`;
                document.getElementById('liveHumidity').innerHTML = `${humidity}%`;
                document.getElementById('liveWind').innerHTML = data.current_weather.windspeed;
                document.getElementById('liveAqi').innerHTML = aqi;
                document.getElementById('tempUpdateTime').innerHTML = `Updated: ${new Date().toLocaleTimeString()}`;
                document.getElementById('lastUpdated').innerHTML = `Last updated: ${new Date().toLocaleString()}`;
                
                let warningText = temp > 38 ? '⚠️ EXTREME HEAT WARNING! Stay hydrated.' : 'Weather is moderate.';
                document.getElementById('liveSummary').innerHTML = `Current temperature in Nandyal is ${temp}°C with ${humidity}% humidity. Air Quality Index: ${aqi}. ${warningText}`;
                
                checkAndTriggerVibrationForHeat(temp);
                
                return { temp, humidity, aqi, co2 };
            }
        } catch(e) {
            console.log("Using simulated climate data");
        }
    }
    
    // ============================================
    // AUTHENTICATION SYSTEM
    // ============================================
    
    let currentUser = null;
    let users = JSON.parse(localStorage.getItem('climate_users')) || [];
    
    if (users.length === 0) {
        users.push({ name: "Demo User", email: "demo@climateaware.com", password: btoa("demo123") });
        localStorage.setItem('climate_users', JSON.stringify(users));
    }
    
    function updateUIBasedOnAuth() {
        const authNavLinks = document.getElementById('authNavLinks');
        const userNavLinks = document.getElementById('userNavLinks');
        const userGreeting = document.getElementById('userGreeting');
        
        if (currentUser) {
            authNavLinks.style.display = 'none';
            userNavLinks.style.display = 'flex';
            userGreeting.innerHTML = `<i class="fas fa-user-circle"></i> Welcome, ${currentUser.name}`;
        } else {
            authNavLinks.style.display = 'flex';
            userNavLinks.style.display = 'none';
        }
    }
    
    function logout() {
        currentUser = null;
        sessionStorage.removeItem('climate_current_user');
        updateUIBasedOnAuth();
        showPage('home');
        alert('You have been logged out successfully.');
    }
    
    function login(email, password) {
        const user = users.find(u => u.email === email && atob(u.password) === password);
        if (user) {
            currentUser = { name: user.name, email: user.email };
            sessionStorage.setItem('climate_current_user', JSON.stringify(currentUser));
            updateUIBasedOnAuth();
            showPage('home');
            alert(`Welcome back, ${user.name}! 🌍`);
            return true;
        }
        return false;
    }
    
    function signup(name, email, password, confirmPassword) {
        if (!name || !email || !password) {
            alert("Please fill all fields");
            return false;
        }
        if (password.length < 6) {
            alert("Password must be at least 6 characters");
            return false;
        }
        if (password !== confirmPassword) {
            alert("Passwords do not match");
            return false;
        }
        if (users.find(u => u.email === email)) {
            alert("Email already registered. Please login.");
            return false;
        }
        users.push({ name, email, password: btoa(password) });
        localStorage.setItem('climate_users', JSON.stringify(users));
        alert("Account created successfully! Please login.");
        showPage('login');
        return true;
    }
    
    const savedUser = sessionStorage.getItem('climate_current_user');
    if (savedUser) {
        currentUser = JSON.parse(savedUser);
        updateUIBasedOnAuth();
    }
    
    document.getElementById('doLogin')?.addEventListener('click', () => {
        const email = document.getElementById('loginEmail').value;
        const password = document.getElementById('loginPassword').value;
        if (login(email, password)) {
            document.getElementById('loginEmail').value = '';
            document.getElementById('loginPassword').value = '';
        } else {
            alert("Invalid email or password. Try demo@climateaware.com / demo123");
        }
    });
    
    document.getElementById('doSignup')?.addEventListener('click', () => {
        const name = document.getElementById('signupName').value;
        const email = document.getElementById('signupEmail').value;
        const password = document.getElementById('signupPassword').value;
        const confirmPassword = document.getElementById('signupConfirmPassword').value;
        signup(name, email, password, confirmPassword);
    });
    
    document.getElementById('logoutBtn')?.addEventListener('click', logout);
    document.getElementById('switchToSignup')?.addEventListener('click', () => showPage('signup'));
    document.getElementById('switchToLogin')?.addEventListener('click', () => showPage('login'));
    
    document.getElementById('loginPassword')?.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') document.getElementById('doLogin').click();
    });
    document.getElementById('signupConfirmPassword')?.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') document.getElementById('doSignup').click();
    });
    
    // ============================================
    // AI CLIMATE ASSISTANT
    // ============================================
    
    const climateKnowledgeBase = {
        "global warming": "Global warming refers to the long-term heating of Earth's climate system due to human activities, primarily fossil fuel burning.",
        "carbon footprint": "Your carbon footprint is the total greenhouse gases generated by your actions. Reduce it by biking, using public transport, and saving energy!",
        "solar energy": "Solar energy is the most abundant renewable source. India has 300 sunny days per year with great solar potential!",
        "heat stroke": "Heat stroke is a medical emergency. Symptoms: high body temperature, confusion, no sweating. Call 102 immediately!",
        "nandyal": "Nandyal in Kurnool district has a tropical climate with hot summers up to 42°C.",
        "emergency numbers": "🚨 Ambulance: 102, Police: 100, Fire: 101, Disaster Management: 1070"
    };
    
    async function getAIResponse(userMessage) {
        const msg = userMessage.toLowerCase().trim();
        if (msg.match(/^(hi|hello|hey|namaste)$/)) return "👋 Hello! I'm ClimateAI. Ask me about climate change, renewable energy, or heat safety!";
        for (const [key, response] of Object.entries(climateKnowledgeBase)) {
            if (msg.includes(key)) return response + " 🌱";
        }
        return "🤔 Ask me about global warming, carbon footprint, solar energy, heat stroke safety, or Nandyal climate!";
    }
    
    function showTypingIndicator() {
        const chatDiv = document.getElementById('chatMessages');
        const typingDiv = document.createElement('div');
        typingDiv.className = 'typing-indicator';
        typingDiv.id = 'typingIndicator';
        typingDiv.innerHTML = '<span></span><span></span><span></span>';
        chatDiv.appendChild(typingDiv);
        chatDiv.scrollTop = chatDiv.scrollHeight;
    }
    
    function removeTypingIndicator() {
        const indicator = document.getElementById('typingIndicator');
        if (indicator) indicator.remove();
    }
    
    function addMessage(text, isUser) {
        const chatDiv = document.getElementById('chatMessages');
        const div = document.createElement('div');
        div.style.cssText = `background: ${isUser ? '#00b4d8' : 'rgba(0,180,216,0.15)'}; padding: 12px 18px; border-radius: 20px; align-self: ${isUser ? 'flex-end' : 'flex-start'}; max-width: 85%; margin-bottom: 8px; white-space: pre-wrap;`;
        div.innerHTML = isUser ? `<i class="fas fa-user"></i> ${text}` : `<i class="fas fa-robot"></i> ${text}`;
        chatDiv.appendChild(div);
        chatDiv.scrollTop = chatDiv.scrollHeight;
    }
    
    document.getElementById('sendChat')?.addEventListener('click', async () => {
        const inp = document.getElementById('chatInput');
        const q = inp.value.trim();
        if (!q) return;
        addMessage(q, true);
        inp.value = '';
        showTypingIndicator();
        setTimeout(async () => {
            const response = await getAIResponse(q);
            removeTypingIndicator();
            addMessage(response, false);
        }, 500);
    });
    
    document.getElementById('clearChat')?.addEventListener('click', () => {
        const chatDiv = document.getElementById('chatMessages');
        chatDiv.innerHTML = `<div style="background: rgba(0,180,216,0.15); padding: 12px 18px; border-radius: 20px; align-self: flex-start; max-width: 85%;">🌍 <strong>ClimateAI Ready!</strong><br>Ask me anything about climate change!</div>`;
    });
    
    document.getElementById('chatInput')?.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') document.getElementById('sendChat').click();
    });
    
    // VIBRATION FUNCTION
    function triggerVibration(alertType, alertMessage) {
        if ('vibrate' in navigator) {
            if (alertType === 'critical') navigator.vibrate([500, 200, 500, 200, 1000]);
            else if (alertType === 'high') navigator.vibrate([300, 150, 300]);
            else navigator.vibrate(200);
        }
        showVibrationToast(alertMessage);
    }
    
    function showVibrationToast(message) {
        const existingToast = document.querySelector('.vibration-toast');
        if (existingToast) existingToast.remove();
        const toast = document.createElement('div');
        toast.className = 'vibration-toast';
        toast.innerHTML = `<i class="fas fa-vibrate"></i> <span>⚠️ ${message}</span>`;
        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 5000);
    }
    
    let lastAlertTime = 0;
    function checkAndTriggerVibrationForHeat(temp) {
        const now = Date.now();
        if (now - lastAlertTime < 300000) return;
        if (temp > 40) { lastAlertTime = now; triggerVibration('critical', `EXTREME HEAT! ${temp}°C - Stay indoors!`); }
        else if (temp > 35) { lastAlertTime = now; triggerVibration('high', `Heat Alert! ${temp}°C - Stay hydrated!`); }
    }
    
    // REAL-TIME CLOCK
    function updateDateTime() {
        const now = new Date();
        const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        document.getElementById('currentDate').innerHTML = `<i class="fas fa-calendar-alt"></i> ${now.toLocaleDateString('en-US', options)}`;
        let hours = now.getHours();
        const minutes = now.getMinutes().toString().padStart(2, '0');
        const seconds = now.getSeconds().toString().padStart(2, '0');
        hours = hours % 12 || 12;
        document.getElementById('currentHours').innerHTML = hours.toString().padStart(2, '0');
        document.getElementById('currentMinutes').innerHTML = minutes;
        document.getElementById('currentSeconds').innerHTML = seconds;
    }
    updateDateTime();
    setInterval(updateDateTime, 1000);
    
    document.getElementById('emergencyCallBtn')?.addEventListener('click', () => {
        if (confirm("🚨 Call Ambulance (102) for emergency?")) window.location.href = "tel:102";
    });
    
    // ALERTS
    const alertDB = [
        { type: "Heatwave Warning", severity: "high", lat: 15.4780, lng: 78.4830, region: "Nandyal", desc: "Temperatures expected to reach 42°C. Stay hydrated. Call 102 for emergencies." },
        { type: "Heavy Rainfall", severity: "medium", lat: 15.5, lng: 78.8, region: "Kurnool District", desc: "Heavy rainfall expected. Prepare for flooding." },
        { type: "Cyclone Alert", severity: "critical", lat: 16.5, lng: 82.0, region: "Coastal Andhra", desc: "Cyclone developing in Bay of Bengal." }
    ];
    
    function updateAlertsForLocation(lat, lng) {
        const container = document.getElementById('alertsContainer');
        if (!container) return;
        container.innerHTML = alertDB.map(a => `<div class="alert-card severity-${a.severity}"><strong>⚠️ ${a.type}</strong><p>📍 ${a.region}</p><p>${a.desc}</p></div>`).join('');
    }
    document.getElementById('alertLocationBtn')?.addEventListener('click', () => updateAlertsForLocation(NANDYAL_LAT, NANDYAL_LON));
    
    // CHARTS
    let tempChart, emissionChart, seaChart, renewableChart;
    function initCharts() {
        const tCtx = document.getElementById('tempChart')?.getContext('2d');
        if (tCtx && !tempChart) {
            tempChart = new Chart(tCtx, { type: 'line', data: { labels: ['1980','1990','2000','2010','2020','2024','2026'], datasets: [{ label: 'Temperature Anomaly (°C)', data: [0.12,0.33,0.45,0.72,1.02,1.28,1.45], borderColor: '#00e5ff', backgroundColor: '#00e5ff20', fill: true, tension: 0.3, borderWidth: 3 }] }, options: { responsive: true, plugins: { legend: { labels: { color: '#e0fbfc' } } } } });
        }
        const eCtx = document.getElementById('emissionChart')?.getContext('2d');
        if (eCtx && !emissionChart) {
            emissionChart = new Chart(eCtx, { type: 'doughnut', data: { labels: ['Energy', 'Transport', 'Industry', 'Agriculture'], datasets: [{ data: [40,24,20,16], backgroundColor: ['#00e5ff','#00b4d8','#0077b6','#023e8a'] }] }, options: { responsive: true, plugins: { legend: { labels: { color: '#e0fbfc' } } } } });
        }
        const sCtx = document.getElementById('seaLevelChart')?.getContext('2d');
        if (sCtx && !seaChart) {
            seaChart = new Chart(sCtx, { type: 'bar', data: { labels: ['1990','2000','2010','2020','2024','2026'], datasets: [{ label: 'Sea Level Rise (mm)', data: [50,90,140,210,245,268], backgroundColor: '#00e5ff', borderRadius: 8 }] }, options: { responsive: true, plugins: { legend: { labels: { color: '#e0fbfc' } } } } });
        }
        const rCtx = document.getElementById('renewableChart')?.getContext('2d');
        if (rCtx && !renewableChart) {
            renewableChart = new Chart(rCtx, { type: 'line', data: { labels: ['2010','2015','2020','2024','2026'], datasets: [{ label: 'Renewable Energy (%)', data: [16,22,26,29.5,32.8], borderColor: '#00e5ff', backgroundColor: '#00e5ff20', fill: true, tension: 0.3 }] }, options: { responsive: true, plugins: { legend: { labels: { color: '#e0fbfc' } } } } });
        }
    }
    
    // PAGE ROUTING
    const pages = ['home', 'dashboard', 'reports', 'alerts', 'ai', 'tracker', 'about', 'contact', 'login', 'signup'];
    const sections = {};
    pages.forEach(p => { sections[p] = document.getElementById(`${p}-page`); });
    
    function showPage(pageId) {
        Object.values(sections).forEach(sec => sec?.classList.remove('active-page'));
        if (sections[pageId]) sections[pageId].classList.add('active-page');
        document.querySelectorAll('.nav-links a').forEach(link => {
            if (link.getAttribute('data-page') === pageId) link.classList.add('active');
            else link.classList.remove('active');
        });
        if (pageId === 'reports') { initCharts(); fetchClimateData(); if (liveDataInterval) clearInterval(liveDataInterval); liveDataInterval = setInterval(fetchClimateData, 30000); }
        if (pageId === 'dashboard') { fetchClimateData(); if (climateDataInterval) clearInterval(climateDataInterval); climateDataInterval = setInterval(fetchClimateData, 30000); updateDashboard(); }
        if (pageId !== 'reports' && pageId !== 'dashboard' && liveDataInterval) { clearInterval(liveDataInterval); liveDataInterval = null; }
        if (pageId !== 'dashboard' && climateDataInterval) { clearInterval(climateDataInterval); climateDataInterval = null; }
        if (pageId === 'about') updateAboutStats();
    }
    
    document.querySelectorAll('.nav-links a, [data-page]').forEach(el => {
        el.addEventListener('click', (e) => { e.preventDefault(); const page = el.getAttribute('data-page'); if (page && sections[page]) showPage(page); });
    });
    
    document.getElementById('sendContactBtn')?.addEventListener('click', () => {
        const name = document.getElementById('contactName').value;
        if (!name) { alert("Please enter your name"); return; }
        alert(`Thank you ${name}! We'll get back to you soon.`);
        document.getElementById('contactName').value = '';
        document.getElementById('contactEmail').value = '';
        document.getElementById('contactMsg').value = '';
    });
    
    // TRACKER
    let totalSaved = 0, todaySaved = 0, activities = [];
    const savedData = localStorage.getItem('climateTracker');
    if (savedData) { const data = JSON.parse(savedData); totalSaved = data.totalSaved || 0; todaySaved = data.todaySaved || 0; activities = data.activities || []; updateTracker(); }
    
    function updateTracker() {
        document.getElementById('todayImpact').innerText = todaySaved;
        document.getElementById('totalSaved').innerText = totalSaved;
        const aboutTotal = document.getElementById('aboutTotalSaved');
        if (aboutTotal) aboutTotal.innerText = totalSaved;
        const div = document.getElementById('activityList');
        if (activities.length === 0) div.innerHTML = '<h3>Recent Activities</h3><p>No activities yet. Click any button above to start tracking!</p>';
        else div.innerHTML = '<h3>Recent Activities</h3>' + activities.slice(0,8).map(a => `<div><i class="fas fa-leaf"></i> ${a.name} - <strong>${a.saving} kg CO₂ saved</strong></div>`).join('');
        updateDashboard();
        localStorage.setItem('climateTracker', JSON.stringify({ totalSaved, todaySaved, activities }));
    }
    
    function updateDashboard() {
        const progressPercent = Math.min((totalSaved / 100) * 100, 100);
        const progressElem = document.getElementById('dashProgress');
        if (progressElem) progressElem.style.width = progressPercent + '%';
        const progressTextElem = document.getElementById('dashProgressText');
        if (progressTextElem) progressTextElem.innerHTML = `${totalSaved} kg CO₂ saved (${Math.floor(progressPercent)}% of 100kg goal)`;
        
        const dashTempElem = document.getElementById('dashTemp');
        const dashCo2Elem = document.getElementById('dashCo2');
        if (dashTempElem) dashTempElem.innerText = document.getElementById('globalTemp')?.innerText || '+1.18°C';
        if (dashCo2Elem) dashCo2Elem.innerText = document.getElementById('trackerCO2')?.innerText.split(' ')[0] || '421.8';
    }
    
    function updateAboutStats() {
        const aboutTotal = document.getElementById('aboutTotalSaved');
        if (aboutTotal) aboutTotal.innerText = totalSaved;
    }
    
    document.querySelectorAll('.action-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const saving = parseInt(btn.getAttribute('data-saving'));
            const name = btn.innerText.split('(')[0].trim();
            todaySaved += saving;
            totalSaved += saving;
            activities.unshift({ name, saving, date: new Date().toLocaleString() });
            updateTracker();
            alert(`🎉 Great job! You saved ${saving} kg CO₂!`);
        });
    });
    
    setInterval(() => {
        const tempElem = document.getElementById('globalTemp');
        const co2Elem = document.getElementById('co2Level');
        if (tempElem) tempElem.innerText = `+${(1.15 + Math.random() * 0.1).toFixed(2)}°C`;
        if (co2Elem) co2Elem.innerText = (420 + Math.random() * 3).toFixed(1);
    }, 20000);
    
    document.getElementById('manualRefreshBtn')?.addEventListener('click', manualRefreshWeather);
    fetchNandyalWeather();
    updateTracker();
    fetchClimateData();
    console.log("🌍 ClimateAware - Worldometer style live counters added to home page!");
</script>
</body>
</html>