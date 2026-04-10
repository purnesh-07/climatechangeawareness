<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Location Climate Alerts - ClimateAware</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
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
            --critical: #E74C3C;
            --high: #E67E22;
            --medium: #F39C12;
            --low: #3498DB;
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
            background: linear-gradient(135deg, rgba(46, 204, 113, 0.15), rgba(52, 152, 219, 0.15));
        }

        .page-header h1 {
            font-size: 2.2rem;
            margin-bottom: 0.5rem;
            color: var(--green);
        }

        /* Location Card */
        .location-card {
            max-width: 800px;
            margin: 2rem auto;
            background: var(--gray);
            border-radius: 24px;
            padding: 1.5rem;
            text-align: center;
            border: 1px solid rgba(46, 204, 113, 0.3);
        }

        .location-status {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 1rem;
        }

        .location-status i {
            font-size: 2rem;
            color: var(--green);
        }

        .location-coords {
            font-family: monospace;
            background: rgba(0,0,0,0.3);
            padding: 8px 15px;
            border-radius: 40px;
            font-size: 0.9rem;
        }

        .get-location-btn {
            background: var(--green);
            color: var(--black);
            border: none;
            padding: 12px 28px;
            border-radius: 40px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 1rem;
            margin-top: 10px;
        }

        .get-location-btn:hover {
            background: var(--accent);
            transform: translateY(-2px);
        }

        .loading-spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid var(--green);
            border-top-color: transparent;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
            margin-left: 10px;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Alerts Container */
        .alerts-container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 1rem 2rem 3rem;
        }

        .section-title {
            font-size: 1.5rem;
            margin: 1.5rem 0 1rem;
            display: flex;
            align-items: center;
            gap: 10px;
            border-left: 4px solid var(--green);
            padding-left: 15px;
        }

        .alert-card {
            background: var(--gray);
            border-radius: 20px;
            margin-bottom: 1.2rem;
            overflow: hidden;
            transition: transform 0.3s;
            border-left: 5px solid;
        }

        .alert-card:hover {
            transform: translateX(5px);
        }

        .alert-critical { border-left-color: var(--critical); }
        .alert-high { border-left-color: var(--high); }
        .alert-medium { border-left-color: var(--medium); }
        .alert-low { border-left-color: var(--low); }

        .alert-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 1.5rem;
            background: rgba(255,255,255,0.05);
            flex-wrap: wrap;
            gap: 10px;
        }

        .alert-type {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .alert-type i {
            font-size: 1.5rem;
        }

        .severity-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 700;
        }
        .severity-critical { background: var(--critical); color: white; }
        .severity-high { background: var(--high); color: white; }
        .severity-medium { background: var(--medium); color: black; }
        .severity-low { background: var(--low); color: white; }

        .alert-body {
            padding: 1rem 1.5rem;
        }

        .alert-desc {
            margin-bottom: 10px;
            line-height: 1.5;
        }

        .alert-advisory {
            background: rgba(46,204,113,0.1);
            padding: 8px 12px;
            border-radius: 12px;
            margin: 10px 0;
            font-size: 0.9rem;
        }

        .alert-meta {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            font-size: 0.75rem;
            opacity: 0.7;
            margin-top: 10px;
        }

        .no-alerts {
            text-align: center;
            padding: 3rem;
            background: var(--gray);
            border-radius: 24px;
        }

        .no-alerts i {
            font-size: 3rem;
            color: var(--green);
            margin-bottom: 1rem;
        }

        /* Footer */
        .footer {
            background: var(--gray);
            padding: 2rem;
            text-align: center;
            border-top: 1px solid rgba(46,204,113,0.3);
            margin-top: 2rem;
        }

        @media (max-width: 768px) {
            .alert-header {
                flex-direction: column;
                align-items: flex-start;
            }
            .location-status {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="nav-container">
        <a href="#" class="logo"><i class="fas fa-leaf"></i> ClimateAware</a>
        <div class="nav-links">
            <a href="#" class="active">My Location Alerts</a>
            <a href="#" id="refreshAlertsBtn" style="cursor: pointer;"><i class="fas fa-sync-alt"></i> Refresh</a>
        </div>
    </div>
</nav>

<main>
    <div class="page-header">
        <h1><i class="fas fa-location-dot"></i> Climate Alerts for My Location</h1>
        <p>Get real-time environmental warnings based on your current position</p>
    </div>

    <!-- Location Card -->
    <div class="location-card" id="locationCard">
        <div class="location-status">
            <i class="fas fa-map-marker-alt"></i>
            <div>
                <div id="locationText">Click below to detect your location</div>
                <div id="locationCoords" class="location-coords" style="margin-top: 8px;">--</div>
            </div>
        </div>
        <button class="get-location-btn" id="getLocationBtn">
            <i class="fas fa-crosshairs"></i> Detect My Location
        </button>
    </div>

    <!-- Alerts Section -->
    <div class="alerts-container" id="alertsContainer">
        <div class="section-title">
            <i class="fas fa-bell"></i>
            <span>Nearby Climate Alerts</span>
        </div>
        <div id="alertsList">
            <div class="no-alerts">
                <i class="fas fa-map-pin"></i>
                <h3>No Location Detected</h3>
                <p>Click "Detect My Location" to see climate alerts near you.</p>
            </div>
        </div>
    </div>
</main>

<footer class="footer">
    <p><i class="fas fa-globe"></i> Climate Awareness Hub — Location-based alerts for a safer tomorrow</p>
    <p style="font-size: 0.8rem; margin-top: 10px;">Alerts are simulated based on region proximity | Real-time data integration available</p>
</footer>

<script>
    // ========== EXTENSIVE CLIMATE ALERTS DATABASE WITH COORDINATES ==========
    const globalAlerts = [
        { id: 1, type: "Wildfire Risk", severity: "high", lat: 36.7783, lng: -119.4179, region: "California, USA", 
          description: "Extreme heat and dry conditions creating dangerous fire weather. Red flag warning in effect for multiple counties.",
          advisory: "Avoid outdoor burning, prepare evacuation plans, stay alert for emergency notifications.",
          source: "NOAA / NWS", radius: 500 },
        { id: 2, type: "Coastal Flooding", severity: "medium", lat: 19.0760, lng: 72.8777, region: "Mumbai, India", 
          description: "High tides combined with storm surge expected. Coastal areas advised to prepare for flooding up to 1.5 meters.",
          advisory: "Move to higher ground if in coastal zones, secure belongings.", source: "IMD", radius: 300 },
        { id: 3, type: "Extreme Heatwave", severity: "high", lat: 40.4168, lng: -3.7038, region: "Madrid, Spain", 
          description: "Temperatures exceeding 42°C (108°F) across Southern Europe. Heat health emergency declared.",
          advisory: "Stay hydrated, avoid outdoor activities 11am-4pm, check on elderly neighbors.", source: "EUMETSAT", radius: 800 },
        { id: 4, type: "Severe Drought", severity: "critical", lat: -1.2864, lng: 36.8172, region: "Nairobi, Kenya", 
          description: "Severe water scarcity affecting agriculture and communities across East Africa.",
          advisory: "Water conservation measures mandatory, humanitarian aid requested.", source: "UN WFP", radius: 600 },
        { id: 5, type: "Air Quality Emergency", severity: "high", lat: 28.6139, lng: 77.2090, region: "Delhi NCR, India", 
          description: "AQI levels reached hazardous conditions (450+). PM2.5 concentrations extremely high.",
          advisory: "Wear N95 masks, use air purifiers, avoid morning walks.", source: "CPCB", radius: 200 },
        { id: 6, type: "Cyclone Warning", severity: "critical", lat: 15.3173, lng: 85.5918, region: "Bay of Bengal", 
          description: "Severe cyclonic storm approaching with wind speeds up to 120 km/h. Coastal evacuations underway.",
          advisory: "Follow evacuation orders immediately, move to cyclone shelters.", source: "IMD / JTWC", radius: 400 },
        { id: 7, type: "Flood Alert", severity: "medium", lat: -3.4653, lng: -62.2159, region: "Amazon Basin, Brazil", 
          description: "Heavy rainfall causing river levels to rise. Flooding expected in riverside communities.",
          advisory: "Monitor water levels, prepare sandbags, move valuables to higher ground.", source: "CEMADEN", radius: 500 },
        { id: 8, type: "Glacier Melting Alert", severity: "medium", lat: 27.9859, lng: 86.9224, region: "Himalayan Region, Nepal", 
          description: "Accelerated glacier retreat observed. Increased risk of glacial lake outburst floods.",
          advisory: "Communities downstream should prepare early warning systems.", source: "ICIMOD", radius: 400 },
        { id: 9, type: "Coral Bleaching", severity: "high", lat: -18.2871, lng: 147.6992, region: "Great Barrier Reef, Australia", 
          description: "Mass coral bleaching event due to rising sea temperatures. 60% of reef affected.",
          advisory: "Marine ecosystem at critical risk, reduce carbon footprint.", source: "ARC Centre", radius: 500 },
        { id: 10, type: "Tropical Storm", severity: "high", lat: 14.5995, lng: 120.9842, region: "Manila, Philippines", 
          description: "Tropical storm approaching Luzon with heavy rainfall and strong winds.",
          advisory: "Prepare emergency kits, follow local evacuation plans.", source: "PAGASA", radius: 300 },
        { id: 11, type: "Sea Level Rise Warning", severity: "medium", lat: 3.2028, lng: 73.2207, region: "Malé, Maldives", 
          description: "King tides causing severe coastal inundation across multiple atolls.",
          advisory: "Coastal protection measures urgently needed.", source: "Maldives Meteorological Service", radius: 200 },
        { id: 12, type: "Thunderstorm Alert", severity: "medium", lat: 51.5074, lng: -0.1278, region: "London, UK", 
          description: "Severe thunderstorms with hail and strong winds expected across southern England.",
          advisory: "Secure outdoor items, avoid travel during peak storm hours.", source: "UK Met Office", radius: 300 },
        { id: 13, type: "Dust Storm", severity: "low", lat: 33.6844, lng: 73.0479, region: "Islamabad, Pakistan", 
          description: "Massive dust plume reducing visibility and air quality across the region.",
          advisory: "Respiratory protection recommended for sensitive groups.", source: "PMD", radius: 250 },
        { id: 14, type: "Freezing Warning", severity: "high", lat: 41.8781, lng: -87.6298, region: "Chicago, USA", 
          description: "Extreme cold warning with wind chills dropping to -35°F (-37°C).",
          advisory: "Limit time outdoors, dress in layers, check on vulnerable neighbors.", source: "NWS", radius: 400 },
        { id: 15, type: "Landslide Risk", severity: "medium", lat: 34.0522, lng: -118.2437, region: "Los Angeles, USA", 
          description: "Heavy rainfall expected in burn scar areas increasing landslide risk.",
          advisory: "Monitor slopes for movement, prepare evacuation routes.", source: "USGS", radius: 150 }
    ];

    let userLocation = null;
    let userAddress = "Not detected";

    // Haversine formula to calculate distance between two coordinates (in km)
    function calculateDistance(lat1, lon1, lat2, lon2) {
        const R = 6371; // Earth's radius in km
        const dLat = (lat2 - lat1) * Math.PI / 180;
        const dLon = (lon2 - lon1) * Math.PI / 180;
        const a = Math.sin(dLat/2) * Math.sin(dLat/2) +
                  Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                  Math.sin(dLon/2) * Math.sin(dLon/2);
        const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
        return R * c;
    }

    // Get approximate region name from coordinates (reverse geocoding simulation)
    async function getLocationName(lat, lng) {
        try {
            // Using OpenStreetMap Nominatim API for reverse geocoding (free, no API key)
            const response = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&zoom=10&addressdetails=1`);
            const data = await response.json();
            if (data && data.display_name) {
                const parts = data.display_name.split(',');
                // Return city and country
                const city = parts[0] || '';
                const country = parts[parts.length - 1] || '';
                return `${city}, ${country}`.trim();
            }
            return `${lat.toFixed(2)}°, ${lng.toFixed(2)}°`;
        } catch (error) {
            return `${lat.toFixed(2)}°, ${lng.toFixed(2)}°`;
        }
    }

    // Find alerts near user location
    function getNearbyAlerts(lat, lng, maxDistance = 500) {
        const nearby = [];
        for (const alert of globalAlerts) {
            const distance = calculateDistance(lat, lng, alert.lat, alert.lng);
            if (distance <= maxDistance) {
                nearby.push({
                    ...alert,
                    distance_km: Math.round(distance),
                    distance_km_display: distance < 1 ? '< 1 km' : `${Math.round(distance)} km`
                });
            }
        }
        // Sort by distance (closest first)
        nearby.sort((a, b) => a.distance_km - b.distance_km);
        return nearby;
    }

    // Get severity class
    function getSeverityClass(severity) {
        return `severity-${severity}`;
    }

    // Get alert icon
    function getAlertIcon(type) {
        const icons = {
            'Wildfire Risk': 'fa-fire',
            'Coastal Flooding': 'fa-water',
            'Extreme Heatwave': 'fa-temperature-high',
            'Severe Drought': 'fa-tint',
            'Air Quality Emergency': 'fa-smog',
            'Cyclone Warning': 'fa-hurricane',
            'Flood Alert': 'fa-house-flood',
            'Glacier Melting Alert': 'fa-mountain',
            'Coral Bleaching': 'fa-fish',
            'Tropical Storm': 'fa-cloud-rain',
            'Sea Level Rise Warning': 'fa-water',
            'Thunderstorm Alert': 'fa-bolt',
            'Dust Storm': 'fa-wind',
            'Freezing Warning': 'fa-snowflake',
            'Landslide Risk': 'fa-mountain'
        };
        return icons[type] || 'fa-exclamation-triangle';
    }

    // Format date
    function getCurrentDate() {
        const now = new Date();
        return now.toLocaleString('en-US', { month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' });
    }

    // Render alerts in the DOM
    function renderAlerts(alerts) {
        const alertsListDiv = document.getElementById('alertsList');
        if (!alertsListDiv) return;

        if (alerts.length === 0) {
            alertsListDiv.innerHTML = `
                <div class="no-alerts">
                    <i class="fas fa-check-circle"></i>
                    <h3>No Active Alerts Nearby</h3>
                    <p>Good news! There are no climate alerts within 500 km of your location.<br>Stay safe and keep monitoring.</p>
                </div>
            `;
            return;
        }

        alertsListDiv.innerHTML = alerts.map(alert => `
            <div class="alert-card alert-${alert.severity}" style="border-left-color: ${alert.severity === 'critical' ? '#E74C3C' : alert.severity === 'high' ? '#E67E22' : alert.severity === 'medium' ? '#F39C12' : '#3498DB'}">
                <div class="alert-header">
                    <div class="alert-type">
                        <i class="fas ${getAlertIcon(alert.type)}" style="color: ${alert.severity === 'critical' ? '#E74C3C' : '#2ECC71'}"></i>
                        <strong>${alert.type}</strong>
                        <span style="font-size: 0.8rem; opacity: 0.7;">📍 ${alert.distance_km_display} away</span>
                    </div>
                    <span class="severity-badge ${getSeverityClass(alert.severity)}">${alert.severity.toUpperCase()}</span>
                </div>
                <div class="alert-body">
                    <div class="alert-desc">
                        <strong>${alert.region}</strong> — ${alert.description}
                    </div>
                    <div class="alert-advisory">
                        <i class="fas fa-shield-alt" style="color: #2ECC71;"></i> ${alert.advisory}
                    </div>
                    <div class="alert-meta">
                        <span><i class="fas fa-database"></i> ${alert.source}</span>
                        <span><i class="fas fa-clock"></i> Updated: ${getCurrentDate()}</span>
                    </div>
                </div>
            </div>
        `).join('');
    }

    // Update location display and fetch alerts
    async function updateLocationAndAlerts(latitude, longitude) {
        userLocation = { lat: latitude, lng: longitude };
        
        // Update location display
        document.getElementById('locationCoords').innerHTML = `${latitude.toFixed(4)}°, ${longitude.toFixed(4)}°`;
        document.getElementById('locationText').innerHTML = '<i class="fas fa-check-circle" style="color:#2ECC71"></i> Location detected!';
        
        // Get location name
        const locationName = await getLocationName(latitude, longitude);
        userAddress = locationName;
        document.getElementById('locationText').innerHTML = `<i class="fas fa-map-pin" style="color:#2ECC71"></i> ${locationName}`;
        
        // Find nearby alerts
        const nearbyAlerts = getNearbyAlerts(latitude, longitude, 600);
        renderAlerts(nearbyAlerts);
        
        // Show toast message
        showToast(`Found ${nearbyAlerts.length} climate alert${nearbyAlerts.length !== 1 ? 's' : ''} near your location`, 'success');
    }

    // Show loading state
    function showLoading() {
        const btn = document.getElementById('getLocationBtn');
        const originalText = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Detecting...';
        btn.disabled = true;
        return originalText;
    }

    function hideLoading(btn, originalText) {
        btn.innerHTML = originalText;
        btn.disabled = false;
    }

    // Show toast notification
    function showToast(message, type = 'info') {
        const existingToast = document.querySelector('.toast');
        if (existingToast) existingToast.remove();
        
        const toast = document.createElement('div');
        toast.className = 'toast';
        toast.style.cssText = `
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: ${type === 'success' ? '#2ECC71' : '#3498DB'};
            color: #121212;
            padding: 12px 20px;
            border-radius: 40px;
            display: flex;
            align-items: center;
            gap: 10px;
            z-index: 10000;
            animation: slideIn 0.3s ease;
            font-weight: 500;
        `;
        toast.innerHTML = `<i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-info-circle'}"></i> ${message}`;
        document.body.appendChild(toast);
        
        // Add animation style if not exists
        if (!document.querySelector('#toastAnimStyle')) {
            const style = document.createElement('style');
            style.id = 'toastAnimStyle';
            style.textContent = `@keyframes slideIn { from { transform: translateX(100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }`;
            document.head.appendChild(style);
        }
        
        setTimeout(() => toast.remove(), 4000);
    }

    // Handle location detection
    function detectLocation() {
        const btn = document.getElementById('getLocationBtn');
        const originalText = showLoading();
        
        if (!navigator.geolocation) {
            hideLoading(btn, originalText);
            document.getElementById('locationText').innerHTML = '<i class="fas fa-exclamation-triangle" style="color:#E74C3C"></i> Geolocation not supported by your browser';
            showToast('Geolocation is not supported by your browser', 'error');
            return;
        }
        
        navigator.geolocation.getCurrentPosition(
            async (position) => {
                hideLoading(btn, originalText);
                const { latitude, longitude } = position.coords;
                await updateLocationAndAlerts(latitude, longitude);
            },
            (error) => {
                hideLoading(btn, originalText);
                let errorMsg = 'Unable to get your location. ';
                switch(error.code) {
                    case error.PERMISSION_DENIED:
                        errorMsg = 'Location permission denied. Please enable location access and try again.';
                        break;
                    case error.POSITION_UNAVAILABLE:
                        errorMsg = 'Location information unavailable.';
                        break;
                    case error.TIMEOUT:
                        errorMsg = 'Location request timed out.';
                        break;
                }
                document.getElementById('locationText').innerHTML = `<i class="fas fa-exclamation-triangle" style="color:#E74C3C"></i> ${errorMsg}`;
                showToast(errorMsg, 'error');
            },
            { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
        );
    }

    // Refresh current location alerts
    function refreshAlerts() {
        if (userLocation) {
            showToast('Refreshing alerts...', 'info');
            const nearbyAlerts = getNearbyAlerts(userLocation.lat, userLocation.lng, 600);
            renderAlerts(nearbyAlerts);
            showToast(`Refreshed: ${nearbyAlerts.length} alert${nearbyAlerts.length !== 1 ? 's' : ''} found`, 'success');
        } else {
            showToast('Please detect your location first', 'info');
        }
    }

    // Initialize event listeners
    function init() {
        document.getElementById('getLocationBtn').addEventListener('click', detectLocation);
        document.getElementById('refreshAlertsBtn').addEventListener('click', refreshAlerts);
        
        // Check if there's a saved location preference (optional)
        if (navigator.geolocation && localStorage.getItem('autoDetectLocation') !== 'false') {
            // Auto-detect on page load
            setTimeout(() => {
                detectLocation();
            }, 500);
        }
    }
    
    init();
</script>
</body>
</html>