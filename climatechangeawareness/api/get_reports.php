<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Climate Reports</title>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>

/* BASIC STYLE */
body {
  font-family: Arial, sans-serif;
  background: #0f172a;
  color: white;
  padding: 20px;
}

/* HEADER */
h1 {
  text-align: center;
  margin-bottom: 10px;
}

p {
  text-align: center;
  margin-bottom: 30px;
}

/* GRID */
.container {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(300px,1fr));
  gap: 20px;
}

/* CARD */
.card {
  background: #1e293b;
  padding: 20px;
  border-radius: 15px;
}

canvas {
  width: 100% !important;
  height: 250px !important;
}

</style>
</head>

<body>

<h1>🌍 Climate Reports</h1>
<p>Data-driven insights on global climate trends</p>

<div class="container">

  <div class="card">
    <h3>Global Temperature</h3>
    <canvas id="tempChart"></canvas>
  </div>

  <div class="card">
    <h3>Carbon Emissions</h3>
    <canvas id="emissionChart"></canvas>
  </div>

  <div class="card">
    <h3>Sea Level Rise</h3>
    <canvas id="seaChart"></canvas>
  </div>

  <div class="card">
    <h3>Renewable Energy</h3>
    <canvas id="renewChart"></canvas>
  </div>

</div>

<script>

// TEMPERATURE
new Chart(document.getElementById("tempChart"), {
  type: "line",
  data: {
    labels: ["2000","2005","2010","2015","2020"],
    datasets: [{
      label: "Temperature °C",
      data: [0.5,0.6,0.8,1.0,1.2],
      borderColor: "red"
    }]
  }
});

// EMISSIONS
new Chart(document.getElementById("emissionChart"), {
  type: "doughnut",
  data: {
    labels: ["Energy","Transport","Industry","Agriculture"],
    datasets: [{
      data: [42,25,19,14],
      backgroundColor: ["green","blue","orange","yellow"]
    }]
  }
});

// SEA LEVEL
new Chart(document.getElementById("seaChart"), {
  type: "line",
  data: {
    labels: ["2000","2010","2020","2030"],
    datasets: [{
      label: "Sea Level (cm)",
      data: [0,5,10,18],
      borderColor: "cyan"
    }]
  }
});

// RENEWABLE
new Chart(document.getElementById("renewChart"), {
  type: "bar",
  data: {
    labels: ["2010","2015","2020","2025"],
    datasets: [{
      label: "Renewable %",
      data: [15,25,35,50],
      backgroundColor: "green"
    }]
  }
});

</script>

</body>
</html>