<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Awareness - ClimateAware</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div id="navbar-placeholder"></div>

    <main>
        <div class="page-header">
            <h1>Climate Awareness</h1>
            <p>Educate yourself about our changing planet</p>
        </div>

        <div class="awareness-grid">
            <div class="awareness-card">
                <i class="fas fa-graduation-cap"></i>
                <h3>What is Climate Change?</h3>
                <p>Climate change refers to long-term shifts in temperatures and weather patterns, primarily caused by human activities like burning fossil fuels.</p>
                <a href="#" class="read-more">Learn More →</a>
            </div>

            <div class="awareness-card">
                <i class="fas fa-industry"></i>
                <h3>Causes & Effects</h3>
                <p>Greenhouse gas emissions, deforestation, and industrial activities are accelerating global warming at unprecedented rates.</p>
                <a href="#" class="read-more">Learn More →</a>
            </div>

            <div class="awareness-card">
                <i class="fas fa-lightbulb"></i>
                <h3>Sustainable Solutions</h3>
                <p>Renewable energy, reforestation, and sustainable agriculture are key solutions to mitigate climate change.</p>
                <a href="#" class="read-more">Learn More →</a>
            </div>

            <div class="awareness-card">
                <i class="fas fa-users"></i>
                <h3>How You Can Help</h3>
                <p>Every action counts - from reducing waste to supporting climate policies and green initiatives.</p>
                <a href="#" class="read-more">Learn More →</a>
            </div>
        </div>

        <div class="facts-section">
            <h2>Climate Facts</h2>
            <div class="facts-carousel" id="facts-carousel">
                <!-- Facts will be populated by JS -->
            </div>
        </div>
    </main>

    <div id="footer-placeholder"></div>

    <script src="js/main.js"></script>
    <script>
        loadComponent('navbar');
        loadComponent('footer');
        loadClimateFacts();
    </script>
</body>
</html>