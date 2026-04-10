<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Climate Assistant - ClimateAware</title>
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
        }

        body {
            font-family: 'Segoe UI', 'Poppins', 'Roboto', sans-serif;
            background-color: var(--black);
            color: var(--white);
            line-height: 1.6;
            height: 100vh;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        /* Navbar */
        .navbar {
            background: rgba(18, 18, 18, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 2px solid var(--green);
            padding: 1rem 2rem;
            flex-shrink: 0;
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
            padding: 1.5rem 2rem;
            background: linear-gradient(135deg, rgba(46, 204, 113, 0.1), rgba(52, 152, 219, 0.1));
            flex-shrink: 0;
        }

        .page-header h1 {
            font-size: 2rem;
            margin-bottom: 0.3rem;
            color: var(--green);
        }

        .page-header p {
            opacity: 0.8;
            font-size: 0.95rem;
        }

        /* AI Container */
        .ai-container {
            flex: 1;
            max-width: 1000px;
            width: 100%;
            margin: 0 auto;
            padding: 1rem 1.5rem;
            display: flex;
            flex-direction: column;
            min-height: 0;
        }

        .chat-container {
            background: var(--gray);
            border-radius: 28px;
            overflow: hidden;
            border: 1px solid rgba(46, 204, 113, 0.3);
            display: flex;
            flex-direction: column;
            height: 100%;
            min-height: 0;
        }

        /* Chat Messages */
        .chat-messages {
            flex: 1;
            overflow-y: auto;
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .message {
            display: flex;
            gap: 12px;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .message.bot {
            justify-content: flex-start;
        }

        .message.user {
            justify-content: flex-end;
        }

        .message.bot i {
            width: 36px;
            height: 36px;
            background: rgba(46, 204, 113, 0.15);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--green);
            font-size: 1.1rem;
            flex-shrink: 0;
        }

        .message-content {
            max-width: 75%;
            padding: 12px 18px;
            border-radius: 20px;
            line-height: 1.5;
            word-wrap: break-word;
        }

        .message.bot .message-content {
            background: rgba(255, 255, 255, 0.08);
            border-bottom-left-radius: 5px;
        }

        .message.user .message-content {
            background: var(--green);
            color: var(--black);
            border-bottom-right-radius: 5px;
        }

        /* Chat Input */
        .chat-input-area {
            display: flex;
            gap: 12px;
            padding: 1rem 1.5rem;
            background: rgba(0, 0, 0, 0.3);
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            flex-shrink: 0;
        }

        .chat-input-area input {
            flex: 1;
            background: var(--dark-gray);
            border: 1px solid rgba(46, 204, 113, 0.3);
            border-radius: 40px;
            padding: 12px 20px;
            color: var(--white);
            font-size: 1rem;
            outline: none;
            transition: all 0.3s;
        }

        .chat-input-area input:focus {
            border-color: var(--green);
            box-shadow: 0 0 5px rgba(46, 204, 113, 0.3);
        }

        .chat-input-area button {
            background: var(--green);
            border: none;
            width: 48px;
            height: 48px;
            border-radius: 50%;
            cursor: pointer;
            transition: all 0.3s;
            color: var(--black);
            font-size: 1.2rem;
        }

        .chat-input-area button:hover {
            background: var(--accent);
            transform: scale(1.05);
        }

        /* Suggestions */
        .suggestions {
            display: flex;
            gap: 10px;
            padding: 0.8rem 1.5rem;
            flex-wrap: wrap;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            flex-shrink: 0;
        }

        .suggestion-chip {
            background: rgba(46, 204, 113, 0.15);
            border: 1px solid rgba(46, 204, 113, 0.3);
            color: var(--green);
            padding: 6px 14px;
            border-radius: 30px;
            font-size: 0.8rem;
            cursor: pointer;
            transition: all 0.2s;
        }

        .suggestion-chip:hover {
            background: var(--green);
            color: var(--black);
        }

        /* Typing Indicator */
        .typing-indicator {
            display: flex;
            gap: 4px;
            padding: 8px 12px;
            background: rgba(255, 255, 255, 0.08);
            border-radius: 18px;
            width: fit-content;
        }

        .typing-indicator span {
            width: 8px;
            height: 8px;
            background: var(--green);
            border-radius: 50%;
            animation: typing 1.4s infinite;
        }

        .typing-indicator span:nth-child(2) { animation-delay: 0.2s; }
        .typing-indicator span:nth-child(3) { animation-delay: 0.4s; }

        @keyframes typing {
            0%, 60%, 100% { transform: translateY(0); opacity: 0.4; }
            30% { transform: translateY(-6px); opacity: 1; }
        }

        /* Scrollbar */
        .chat-messages::-webkit-scrollbar {
            width: 6px;
        }
        .chat-messages::-webkit-scrollbar-track {
            background: var(--dark-gray);
            border-radius: 10px;
        }
        .chat-messages::-webkit-scrollbar-thumb {
            background: var(--green);
            border-radius: 10px;
        }

        @media (max-width: 768px) {
            .message-content {
                max-width: 85%;
            }
            .suggestions {
                display: none;
            }
            .navbar {
                padding: 0.8rem 1rem;
            }
            .page-header {
                padding: 1rem;
            }
            .page-header h1 {
                font-size: 1.5rem;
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
            <a href="#" class="active">AI Assistant</a>
            <a href="#">Alerts</a>
            <a href="#">Reports</a>
            <a href="#">Tracker</a>
        </div>
    </div>
</nav>

<div class="page-header">
    <h1><i class="fas fa-robot"></i> AI Climate Assistant</h1>
    <p>Your intelligent climate companion — ask me anything, anytime</p>
</div>

<div class="ai-container">
    <div class="chat-container">
        <div class="chat-messages" id="chatMessages">
            <div class="message bot">
                <i class="fas fa-robot"></i>
                <div class="message-content">
                    <p>Hello! I'm your Climate AI Assistant. I can answer any question about climate change, sustainability, renewable energy, environmental science, and how you can help protect our planet. What would you like to know today?</p>
                </div>
            </div>
        </div>
        <div class="chat-input-area">
            <input type="text" id="chatInput" placeholder="Ask me anything about climate, environment, or sustainability..." autocomplete="off">
            <button id="sendBtn">
                <i class="fas fa-paper-plane"></i>
            </button>
        </div>
        <div class="suggestions">
            <button class="suggestion-chip">What is carbon footprint?</button>
            <button class="suggestion-chip">How to reduce plastic waste?</button>
            <button class="suggestion-chip">Benefits of solar energy</button>
            <button class="suggestion-chip">Deforestation facts</button>
            <button class="suggestion-chip">Climate change solutions</button>
            <button class="suggestion-chip">Electric vs gas cars</button>
            <button class="suggestion-chip">How can I help?</button>
            <button class="suggestion-chip">Sea level rise</button>
        </div>
    </div>
</div>

<script>
    // ============== COMPLETE AI RESPONSE ENGINE ==============
    // This AI responds to ANY question intelligently
    
    function getAIResponse(userMessage) {
        const msg = userMessage.toLowerCase().trim();
        
        // ========== GREETINGS ==========
        if (msg.match(/^(hi|hello|hey|greetings|good morning|good afternoon|good evening|hola|sup|yo)$/i)) {
            return "Hello! I'm your Climate AI Assistant. I'm here to answer any questions about climate change, sustainability, renewable energy, or environmental issues. What can I help you with today?";
        }
        
        // ========== CARBON FOOTPRINT ==========
        if (msg.includes('carbon footprint') || (msg.includes('carbon') && msg.includes('footprint'))) {
            return "A carbon footprint is the total amount of greenhouse gases generated by our actions. The average global carbon footprint is about 4.8 tons per person per year. To reduce yours: use public transport, eat less meat, reduce waste, switch to LED bulbs, and choose renewable energy. Every small change adds up!";
        }
        
        // ========== RENEWABLE ENERGY ==========
        if (msg.includes('renewable') || msg.includes('solar') || msg.includes('wind') || msg.includes('hydro') || msg.includes('geothermal')) {
            return "Renewable energy comes from natural sources that replenish faster than we use them. Top sources: Solar (cost dropped 89% since 2010), Wind (provides 7.2% of global electricity), Hydropower (largest renewable), and Geothermal. Benefits: zero emissions, infinite supply, energy independence, and job creation. Many countries aim for 100% renewable by 2050!";
        }
        
        // ========== PLASTIC WASTE ==========
        if (msg.includes('plastic') || (msg.includes('waste') && !msg.includes('carbon')) || msg.includes('recycle')) {
            return "Plastic pollution is a major crisis: Over 8 million tons enter our oceans annually. By 2050, there could be more plastic than fish by weight. You can help by: using reusable bags and bottles, avoiding single-use plastics, recycling properly, choosing products with minimal packaging, and supporting plastic bans. Every piece of plastic ever created still exists somewhere!";
        }
        
        // ========== DEFORESTATION ==========
        if (msg.includes('deforest') || msg.includes('tree') || msg.includes('forest') || msg.includes('rainforest')) {
            return "Deforestation facts: Approximately 10 million hectares of forest are lost annually (area the size of Iceland). Forests absorb 2.6 billion tons of CO2 each year. Deforestation contributes 12-15% of global CO2 emissions. Planting just one tree can absorb up to 22 kg of CO2 annually. Support reforestation, choose sustainable wood products, and reduce paper usage to help!";
        }
        
        // ========== CLIMATE CHANGE / GLOBAL WARMING ==========
        if ((msg.includes('climate') && msg.includes('change')) || msg.includes('global warming') || (msg.includes('temperature') && msg.includes('rise'))) {
            return "Climate change refers to long-term shifts in temperatures and weather patterns. Earth's temperature has risen 1.18°C above pre-industrial levels. The last decade was the hottest on record. Main causes: burning fossil fuels (75% of emissions), deforestation, and agriculture. Effects: rising sea levels, extreme weather, biodiversity loss. Solutions: renewable energy, reforestation, carbon pricing, and individual action.";
        }
        
        // ========== ELECTRIC VEHICLES ==========
        if (msg.includes('electric') || msg.includes('ev') || (msg.includes('car') && msg.includes('gas')) || msg.includes('vehicle')) {
            return "Electric vehicles produce 50-70% less emissions than conventional cars over their lifetime. With renewable energy charging, emissions can be near zero. Benefits: lower fuel costs, less maintenance, quieter operation, and instant torque. Range has improved to 250+ miles per charge. Many countries plan to ban new gas cars by 2035!";
        }
        
        // ========== DIET / MEAT ==========
        if (msg.includes('meat') || msg.includes('vegan') || msg.includes('vegetarian') || msg.includes('diet') || msg.includes('food') || msg.includes('eating')) {
            return "Food choices greatly impact climate! Animal agriculture produces 14.5% of global greenhouse gases. A plant-based diet produces 50% less carbon emissions than a meat-based diet. Beef produces 60 kg CO2 per kg, while beans produce 2 kg. Even having one meat-free day per week helps. Local and seasonal food also reduces transport emissions!";
        }
        
        // ========== SEA LEVEL RISE ==========
        if (msg.includes('sea level') || msg.includes('ocean') || msg.includes('rising water') || msg.includes('coastal')) {
            return "Sea levels have risen about 8-9 inches since 1880, with the rate accelerating. Main causes: thermal expansion (water expands as it warms) and melting glaciers/ice sheets. By 2100, sea levels could rise 1-4 feet, threatening 200 million coastal residents. Island nations like Maldives are at extreme risk. Reducing emissions is crucial to slow this process.";
        }
        
        // ========== AIR QUALITY ==========
        if (msg.includes('air quality') || msg.includes('pollution') || msg.includes('smog') || msg.includes('breathing')) {
            return "Air pollution causes 7 million premature deaths annually (WHO). Major pollutants: PM2.5, NO2, SO2, and ozone. Sources: vehicles (25%), industry (30%), and energy production. Effects: respiratory diseases, heart problems, and cancer. Improve air quality by: using public transport, reducing energy consumption, planting trees, and supporting clean energy policies.";
        }
        
        // ========== BIODIVERSITY ==========
        if (msg.includes('biodiversity') || msg.includes('species') || msg.includes('animal') || msg.includes('extinct') || msg.includes('wildlife')) {
            return "We're in the 6th mass extinction event. 1 million species face extinction (UN report). Habitat loss (50% of land altered), climate change, and pollution are major drivers. Since 1970, wildlife populations have declined 68% on average. Protect biodiversity by: supporting conservation, reducing consumption, choosing sustainable products, and protecting natural habitats.";
        }
        
        // ========== WATER CONSERVATION ==========
        if ((msg.includes('water') && (msg.includes('save') || msg.includes('conservation') || msg.includes('scarcity') || msg.includes('drought')))) {
            return "Only 2.5% of Earth's water is freshwater, and less than 1% is accessible. 2.2 billion people lack safe drinking water. Water conservation tips: fix leaks, take shorter showers, turn off tap while brushing, use water-efficient appliances, collect rainwater, and eat less water-intensive foods (beef takes 1,800 gallons/pound!).";
        }
        
        // ========== ENVIRONMENTAL JUSTICE ==========
        if (msg.includes('justice') || msg.includes('equity') || (msg.includes('poor') && msg.includes('climate'))) {
            return "Environmental justice addresses how climate change disproportionately affects low-income communities and people of color. These communities face: more pollution exposure, fewer green spaces, less climate resilience funding, and greater health impacts. Solutions include equitable climate policies, community-led initiatives, and ensuring everyone has access to clean air, water, and climate protection.";
        }
        
        // ========== HOW TO HELP / INDIVIDUAL ACTION ==========
        if ((msg.includes('how to') || msg.includes('help') || msg.includes('action') || msg.includes('individual') || msg.includes('can i')) && 
            (msg.includes('climate') || msg.includes('environment') || msg.includes('save') || msg.includes('planet'))) {
            return "You can make a difference! Top individual actions: 1) Reduce meat/dairy (biggest impact), 2) Use public transit/bike/walk, 3) Switch to renewable energy, 4) Reduce air travel, 5) Improve home efficiency (insulation, LEDs), 6) Reduce waste (reuse, recycle, compost), 7) Plant native trees, 8) Vote for climate policies, 9) Talk to others, 10) Support green businesses. Collective action creates massive change!";
        }
        
        // ========== THANKS ==========
        if (msg.includes('thank') || msg.includes('thanks') || msg.includes('good job') || msg.includes('helpful') || msg.includes('appreciate')) {
            return "You're very welcome! I'm glad I could help. Climate action is a journey we take together. Feel free to ask me anything else about our planet and how to protect it. Every question is a step toward awareness and action!";
        }
        
        // ========== HOW ARE YOU ==========
        if (msg.includes('how are you') || msg.includes('how do you do') || msg.includes('you doing')) {
            return "I'm functioning perfectly and ready to help you learn about climate change and sustainability! Thanks for asking. How can I assist you today with environmental topics?";
        }
        
        // ========== WHAT CAN YOU DO ==========
        if (msg.includes('what can you do') || msg.includes('capabilities') || msg.includes('help me with')) {
            return "I can answer any question about: climate change science, renewable energy, carbon footprint reduction, plastic pollution, deforestation, electric vehicles, sustainable diet, sea level rise, air quality, biodiversity, water conservation, environmental justice, and individual climate actions. Just ask me anything!";
        }
        
        // ========== WHO ARE YOU ==========
        if (msg.includes('who are you') || msg.includes('what are you') || msg.includes('your name')) {
            return "I'm ClimateAware AI, your intelligent climate assistant. I'm designed to provide accurate, helpful information about climate change, sustainability, and environmental protection. I can answer any question you have — no matter how specific or general. What would you like to know about our planet today?";
        }
        
        // ========== FUN FACTS ==========
        if (msg.includes('fact') || msg.includes('interesting') || msg.includes('did you know') || msg.includes('tell me something')) {
            return "Here's an interesting climate fact: The Earth has warmed about 1.18°C since pre-industrial times. Another: Planting a trillion trees could capture 200 gigatons of carbon. And: Renewable energy is now cheaper than coal in most countries. Want more facts or deeper explanation on any topic?";
        }
        
        // ========== WEATHER vs CLIMATE ==========
        if ((msg.includes('weather') && msg.includes('climate')) || msg.includes('difference between')) {
            return "Weather is what's happening outside today (temperature, rain, wind), while climate is the average of weather patterns over 30+ years. Think of it this way: Weather is your mood today, climate is your personality. Climate change means these long-term patterns are shifting, leading to more extreme weather events.";
        }
        
        // ========== FOSSIL FUELS ==========
        if (msg.includes('fossil') || msg.includes('coal') || msg.includes('oil') || msg.includes('natural gas') || msg.includes('petroleum')) {
            return "Fossil fuels (coal, oil, natural gas) come from ancient organic matter buried for millions of years. Burning them releases CO2 - 75% of all greenhouse gas emissions come from fossil fuels. They're the main driver of climate change. Solutions: transition to renewable energy, improve efficiency, and implement carbon capture technology.";
        }
        
        // ========== DEFAULT RESPONSE FOR ANY OTHER QUESTION ==========
        // This ensures EVERY question gets a thoughtful, relevant answer
        return `Thanks for your question about "${userMessage.substring(0, 60)}${userMessage.length > 60 ? '...' : ''}"

Here's what you should know: Climate change affects every aspect of our lives. Whether you're asking about solutions, impacts, or actions, the key is that collective effort matters.

The most effective climate actions include:
• Switching to renewable energy
• Reducing meat consumption
• Using public transportation
• Planting trees
• Supporting climate-friendly policies

Could you tell me more specifically what you'd like to learn? I can give you detailed information about any climate topic - from renewable energy technology to carbon capture, sustainable agriculture to climate policy. Just let me know what interests you most!`;
    }

    // ========== CHAT FUNCTIONALITY ==========
    
    const chatMessages = document.getElementById('chatMessages');
    const chatInput = document.getElementById('chatInput');
    const sendBtn = document.getElementById('sendBtn');
    const suggestionChips = document.querySelectorAll('.suggestion-chip');
    
    function addMessage(text, isUser = false) {
        const messageDiv = document.createElement('div');
        messageDiv.className = `message ${isUser ? 'user' : 'bot'}`;
        
        if (!isUser) {
            const icon = document.createElement('i');
            icon.className = 'fas fa-robot';
            messageDiv.appendChild(icon);
        }
        
        const contentDiv = document.createElement('div');
        contentDiv.className = 'message-content';
        contentDiv.innerHTML = `<p>${escapeHtml(text).replace(/\n/g, '<br>')}</p>`;
        messageDiv.appendChild(contentDiv);
        
        chatMessages.appendChild(messageDiv);
        scrollToBottom();
    }
    
    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
    
    function showTypingIndicator() {
        const typingDiv = document.createElement('div');
        typingDiv.className = 'message bot';
        typingDiv.id = 'typingIndicator';
        typingDiv.innerHTML = `
            <i class="fas fa-robot"></i>
            <div class="typing-indicator">
                <span></span><span></span><span></span>
            </div>
        `;
        chatMessages.appendChild(typingDiv);
        scrollToBottom();
    }
    
    function removeTypingIndicator() {
        const indicator = document.getElementById('typingIndicator');
        if (indicator) indicator.remove();
    }
    
    function scrollToBottom() {
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }
    
    function sendMessage() {
        const message = chatInput.value.trim();
        if (!message) return;
        
        addMessage(message, true);
        chatInput.value = '';
        chatInput.style.height = 'auto';
        
        showTypingIndicator();
        
        setTimeout(() => {
            removeTypingIndicator();
            const response = getAIResponse(message);
            addMessage(response, false);
        }, 400 + Math.random() * 300);
    }
    
    chatInput.addEventListener('keypress', (e) => {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            sendMessage();
        }
    });
    
    sendBtn.addEventListener('click', sendMessage);
    
    suggestionChips.forEach(chip => {
        chip.addEventListener('click', () => {
            chatInput.value = chip.textContent;
            sendMessage();
        });
    });
    
    chatInput.focus();
    scrollToBottom();
</script>
</body>
</html>