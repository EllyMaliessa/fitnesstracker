
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FitTrack Elite | Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #080d18;
            color: #f5f7ff;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: #101a2c;
            padding: 16px 5%;
            border-bottom: 1px solid #26344b;
        }

        .navbar-brand {
            color: #20d9e8 !important;
            font-size: 23px;
            font-weight: bold;
        }

        .nav-link {
            color: #c4ccda !important;
            margin-left: 15px;
        }

        .nav-link:hover,
        .nav-link.active {
            color: #20d9e8 !important;
        }

        .container-main {
            width: 90%;
            max-width: 1250px;
            margin: 35px auto;
        }

        .welcome {
            margin-bottom: 30px;
        }

        .welcome h1 {
            font-weight: bold;
            font-size: 30px;
        }

        .welcome p {
            color: #9caac0;
        }

        .highlight {
            color: #20d9e8;
        }

        .card-custom {
            background: #111d30;
            border: 1px solid #263750;
            border-radius: 15px;
            padding: 22px;
            height: 100%;
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        }

        .card-custom h5 {
            font-size: 16px;
            color: #dce7f8;
            margin-bottom: 18px;
        }

        .stat-number {
            font-size: 30px;
            font-weight: bold;
            color: #20d9e8;
        }

        .stat-label {
            color: #91a0b8;
            font-size: 13px;
        }

        .icon-box {
            width: 45px;
            height: 45px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(32,217,232,0.12);
            color: #20d9e8;
            font-size: 20px;
            margin-bottom: 15px;
        }

        .progress {
            background: #26344b;
            height: 10px;
            border-radius: 20px;
        }

        .progress-bar {
            background: linear-gradient(90deg, #20d9e8, #b44dff);
        }

        .form-control {
            background: #0b1423;
            border: 1px solid #35445d;
            color: white;
        }

        .form-control:focus {
            background: #0b1423;
            color: white;
            border-color: #20d9e8;
            box-shadow: none;
        }

        .btn-custom {
            background: #20d9e8;
            color: #07111d;
            border: none;
            font-weight: bold;
        }

        .btn-custom:hover {
            background: #13b9c8;
            color: #07111d;
        }

        .quick-link {
            display: block;
            text-decoration: none;
            color: #e8efff;
            background: #0b1628;
            border: 1px solid #263750;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 10px;
            transition: 0.2s;
        }

        .quick-link:hover {
            border-color: #20d9e8;
            color: #20d9e8;
            transform: translateY(-2px);
        }

        .quick-link i {
            color: #20d9e8;
            margin-right: 10px;
        }

        .quote {
            color: #b9c5d8;
            font-style: italic;
            line-height: 1.7;
        }

        .chart-container {
            position: relative;
            height: 260px;
        }

        .small-note {
            color: #8797b0;
            font-size: 12px;
        }

        footer {
            text-align: center;
            padding: 25px;
            color: #718099;
            border-top: 1px solid #26344b;
            margin-top: 50px;
        }

        @media (max-width: 768px) {
            .container-main {
                width: 94%;
            }

            .welcome h1 {
                font-size: 24px;
            }
        }
    </style>
</head>

<body>

<!-- Navigation -->
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="dashboard.html">
            <i class="fa-solid fa-heart-pulse"></i> FitTrack Elite
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            <div class="navbar-nav ms-auto">
                <a class="nav-link active" href="dashboard.html">Dashboard</a>
                <a class="nav-link" href="bmi.html">BMI Calculator</a>
                <a class="nav-link" href="diet.html">Diet Plan</a>
                <a class="nav-link" href="workout.html">Workout</a>
            </div>
        </div>
    </div>
</nav>


<main class="container-main">

    <!-- Welcome -->
    <div class="welcome">
        <h1>Welcome Back, <span class="highlight">Athlete!</span></h1>
        <p>Track your fitness progress and stay consistent with your goals.</p>
        <p class="small-note" id="currentDate"></p>
    </div>


    <!-- Statistics -->
    <div class="row g-4 mb-4">

        <div class="col-md-3 col-6">
            <div class="card-custom">
                <div class="icon-box">
                    <i class="fa-solid fa-shoe-prints"></i>
                </div>
                <div class="stat-number" id="stepsDisplay">1,000</div>
                <div class="stat-label">Daily Steps</div>
            </div>
        </div>

        <div class="col-md-3 col-6">
            <div class="card-custom">
                <div class="icon-box">
                    <i class="fa-solid fa-fire"></i>
                </div>
                <div class="stat-number" id="caloriesDisplay">50</div>
                <div class="stat-label">Calories Burned</div>
            </div>
        </div>

        <div class="col-md-3 col-6">
            <div class="card-custom">
                <div class="icon-box">
                    <i class="fa-solid fa-dumbbell"></i>
                </div>
                <div class="stat-number" id="workoutDisplay">0</div>
                <div class="stat-label">Workout Minutes This Week</div>
            </div>
        </div>

        <div class="col-md-3 col-6">
            <div class="card-custom">
                <div class="icon-box">
                    <i class="fa-solid fa-utensils"></i>
                </div>
                <div class="stat-number" id="macroDisplay">0g</div>
                <div class="stat-label">Total Daily Macros</div>
            </div>
        </div>

    </div>


    <!-- Steps Progress -->
    <div class="row g-4 mb-4">

        <div class="col-lg-8">
            <div class="card-custom">
                <h5><i class="fa-solid fa-bullseye highlight"></i> Daily Steps Goal</h5>

                <div class="d-flex justify-content-between mb-2">
                    <span class="small-note">Your progress</span>
                    <strong id="stepsPercentage">10%</strong>
                </div>

                <div class="progress mb-3">
                    <div class="progress-bar" id="stepsProgress"
                        style="width: 10%"></div>
                </div>

                <p class="small-note" id="stepsMessage">
                    Keep moving! You're making progress.
                </p>

                <form id="stepsForm" class="row g-2">
                    <div class="col-md-8">
                        <input type="number" id="stepsInput"
                            class="form-control"
                            min="0"
                            placeholder="Enter today's steps"
                            required>
                    </div>

                    <div class="col-md-4">
                        <button type="submit" class="btn btn-custom w-100">
                            Update Steps
                        </button>
                    </div>
                </form>
            </div>
        </div>


        <div class="col-lg-4">
            <div class="card-custom">
                <h5><i class="fa-solid fa-calendar-check highlight"></i> Today's Reminder</h5>

                <p><i class="fa-solid fa-clock highlight me-2"></i> Workout Time</p>
                <p class="small-note">Stay active and complete your daily exercise.</p>

                <hr style="border-color:#35445d">

                <p><i class="fa-solid fa-apple-whole highlight me-2"></i> Meal Reminder</p>
                <p class="small-note">Remember to eat balanced meals and drink enough water.</p>
            </div>
        </div>

    </div>


    <!-- Charts -->
    <div class="row g-4 mb-4">

        <div class="col-lg-8">
            <div class="card-custom">
                <h5><i class="fa-solid fa-chart-line highlight"></i> Weekly Calories Overview</h5>
                <div class="chart-container">
                    <canvas id="caloriesChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card-custom">
                <h5><i class="fa-solid fa-chart-pie highlight"></i> Daily Macronutrients</h5>
                <div class="chart-container">
                    <canvas id="macroChart"></canvas>
                </div>
            </div>
        </div>

    </div>


    <!-- Activity and Quick Links -->
    <div class="row g-4 mb-4">

        <div class="col-lg-7">
            <div class="card-custom">
                <h5><i class="fa-solid fa-chart-column highlight"></i> Weekly Workout Activity</h5>
                <div class="chart-container">
                    <canvas id="activityChart"></canvas>
                </div>
            </div>
        </div>


        <div class="col-lg-5">
            <div class="card-custom">
                <h5><i class="fa-solid fa-bolt highlight"></i> Quick Access</h5>

                <a href="bmi.html" class="quick-link">
                    <i class="fa-solid fa-calculator"></i> BMI Calculator
                </a>

                <a href="diet.html" class="quick-link">
                    <i class="fa-solid fa-bowl-food"></i> Diet Plan
                </a>

                <a href="workout.html" class="quick-link">
                    <i class="fa-solid fa-dumbbell"></i> Workout Plan
                </a>

                <a href="#" class="quick-link" onclick="showMotivation(event)">
                    <i class="fa-solid fa-heart"></i> Daily Motivation
                </a>
            </div>
        </div>

    </div>


    <!-- Motivation -->
    <div class="card-custom text-center">
        <h5><i class="fa-solid fa-quote-left highlight"></i> Daily Motivation</h5>
        <p class="quote" id="motivationText">
            "The only bad workout is the one that didn't happen."
        </p>
    </div>

</main>


<footer>
    <p class="mb-0">© 2026 FitTrack Elite. All Rights Reserved.</p>
</footer>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Helper function to read data from localStorage
    function getStoredNumber(key, defaultValue = 0) {
        const value = localStorage.getItem(key);

        if (value === null) return defaultValue;

        const number = Number(value);
        return Number.isFinite(number) ? number : defaultValue;
    }

    function getStoredArray(key, defaultValue = []) {
        try {
            const value = JSON.parse(localStorage.getItem(key));
            return Array.isArray(value) ? value : defaultValue;
        } catch (error) {
            return defaultValue;
        }
    }


    // Current date
    const today = new Date();

    document.getElementById("currentDate").textContent =
        today.toLocaleDateString("en-MY", {
            weekday: "long",
            year: "numeric",
            month: "long",
            day: "numeric"
        });


    // Steps calculation
    let steps = getStoredNumber("steps", 1000);
    const caloriesBurned = Math.round(steps / 20);

    const stepsGoal = 10000;
    const progress = Math.min((steps / stepsGoal) * 100, 100);

    document.getElementById("stepsDisplay").textContent =
        steps.toLocaleString();

    document.getElementById("caloriesDisplay").textContent =
        caloriesBurned.toLocaleString();

    document.getElementById("stepsPercentage").textContent =
        Math.round(progress) + "%";

    document.getElementById("stepsProgress").style.width =
        progress + "%";

    document.getElementById("stepsMessage").textContent =
        steps >= stepsGoal
            ? "Excellent! You have achieved your daily steps goal!"
            : "Keep going! You need " +
              (stepsGoal - steps).toLocaleString() +
              " more steps to reach your goal.";


    // Update steps
    document.getElementById("stepsForm").addEventListener("submit", function(event) {
        event.preventDefault();

        const newSteps = Number(document.getElementById("stepsInput").value);

        if (!Number.isFinite(newSteps) || newSteps < 0) {
            alert("Please enter a valid number of steps.");
            return;
        }

        localStorage.setItem("steps", newSteps);
        location.reload();
    });


    // Macronutrients
    const protein = getStoredNumber("protein", 0);
    const carbs = getStoredNumber("carbs", 0);
    const fat = getStoredNumber("fat", 0);

    const totalMacros = protein + carbs + fat;

    document.getElementById("macroDisplay").textContent =
        totalMacros + "g";


    // Workout activity
    const workoutLogs = getStoredArray("workout_logs");

    const weeklyActivity = [0, 0, 0, 0, 0, 0, 0];

    const startOfWeek = new Date();
    const day = startOfWeek.getDay();

    // Monday as the first day of the week
    const mondayOffset = day === 0 ? -6 : 1 - day;
    startOfWeek.setDate(startOfWeek.getDate() + mondayOffset);
    startOfWeek.setHours(0, 0, 0, 0);

    workoutLogs.forEach(function(log) {
        if (!log.date) return;

        const workoutDate = new Date(log.date);

        if (isNaN(workoutDate.getTime())) return;

        workoutDate.setHours(0, 0, 0, 0);

        const difference =
            Math.floor((workoutDate - startOfWeek) / 86400000);

        if (difference >= 0 && difference < 7) {
            weeklyActivity[difference] += 45;
        }
    });

    const totalWorkoutMinutes =
        weeklyActivity.reduce((total, minutes) => total + minutes, 0);

    document.getElementById("workoutDisplay").textContent =
        totalWorkoutMinutes;


    // Weekly calories
    const defaultCalories = [300, 450, 200, 600, 350, 700, 400];
    const savedCalories = getStoredArray("chart_data");

    const caloriesData = savedCalories.length === 7
        ? savedCalories.map(value => Number(value) || 0)
        : defaultCalories;

    // Use today's step calories for today's chart value
    const todayIndex = (today.getDay() + 6) % 7;

    if (savedCalories.length !== 7) {
        caloriesData[todayIndex] = caloriesBurned;
    }


    // Chart common settings
    Chart.defaults.color = "#aab8cc";
    Chart.defaults.font.family = "Arial";


    // Calories line chart
    new Chart(document.getElementById("caloriesChart"), {
        type: "line",
        data: {
            labels: ["Monday", "Tuesday", "Wednesday", "Thursday",
                     "Friday", "Saturday", "Sunday"],
            datasets: [{
                label: "Calories Burned",
                data: caloriesData,
                borderColor: "#20d9e8",
                backgroundColor: "rgba(32,217,232,0.12)",
                fill: true,
                tension: 0.4,
                pointBackgroundColor: "#b44dff"
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    labels: { color: "#dce7f8" }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: "#263750" }
                },
                x: {
                    grid: { display: false }
                }
            }
        }
    });


    // Macronutrients pie chart
    new Chart(document.getElementById("macroChart"), {
        type: "doughnut",
        data: {
            labels: ["Protein", "Carbs", "Fat"],
            datasets: [{
                data: [protein, carbs, fat],
                backgroundColor: ["#20d9e8", "#b44dff", "#ff6584"],
                borderColor: "#111d30",
                borderWidth: 3
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: "bottom",
                    labels: {
                        color: "#dce7f8",
                        padding: 15
                    }
                }
            }
        }
    });


    // Weekly workout bar chart
    new Chart(document.getElementById("activityChart"), {
        type: "bar",
        data: {
            labels: ["Monday", "Tuesday", "Wednesday", "Thursday",
                     "Friday", "Saturday", "Sunday"],
            datasets: [{
                label: "Workout Minutes",
                data: weeklyActivity,
                backgroundColor: "#20d9e8",
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    labels: { color: "#dce7f8" }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: "#263750" }
                },
                x: {
                    grid: { display: false }
                }
            }
        }
    });


    // Daily motivation
    function showMotivation(event) {
        event.preventDefault();

        const quotes = [
            "The only bad workout is the one that didn't happen.",
            "Small progress is still progress.",
            "Your body can do it. It's your mind you need to convince.",
            "Don't stop when you're tired. Stop when you're done.",
            "Consistency is more important than perfection."
        ];

        const randomQuote =
            quotes[Math.floor(Math.random() * quotes.length)];

        document.getElementById("motivationText").textContent =
            '"' + randomQuote + '"';
    }
</script>

</body>
</html>
