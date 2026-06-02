<?php
date_default_timezone_set("Asia/Kuala_Lumpur");
session_start();
if (!isset($_SESSION['user'])) { header("Location: index.php"); exit(); }

// ============================================
// FAKE DATA DEFAULT (UNTUK FIRST TIME)
// ============================================
$fake_protein = 85;
$fake_carbs = 150;
$fake_fat = 50;
$fake_steps = 5800;
$fake_chart_data = [320, 450, 380, 520, 290, 680, 490];
$fake_weekly_activity = [35, 42, 28, 55, 68, 85, 45];

// ============================================
// GUNA DATA SESSION JIKA ADA (USER DAH LOG)
// ============================================

// Macros - dari diet page
$protein = (isset($_SESSION['protein']) && $_SESSION['protein'] > 0) ? $_SESSION['protein'] : $fake_protein;
$carbs = (isset($_SESSION['carbs']) && $_SESSION['carbs'] > 0) ? $_SESSION['carbs'] : $fake_carbs;
$fat = (isset($_SESSION['fat']) && $_SESSION['fat'] > 0) ? $_SESSION['fat'] : $fake_fat;

// Steps
$current_steps = (isset($_SESSION['steps']) && $_SESSION['steps'] > 0) ? $_SESSION['steps'] : $fake_steps;
$burned_today = round($current_steps / 20);
$step_perc = min(($current_steps / 10000) * 100, 100);

// Chart data (calories)
if (isset($_SESSION['chart_data']) && !empty($_SESSION['chart_data'])) {
    $chart_data = $_SESSION['chart_data'];
    $chart_data[4] = $burned_today;
} else {
    $chart_data = $fake_chart_data;
    $chart_data[4] = $burned_today;
}

// WEEKLY ACTIVITY untuk BAR CHART - dari workout logs
$weekly_activity = $fake_weekly_activity; // start dengan fake

if (!empty($_SESSION['workout_logs'])) {
    $temp_activity = [0, 0, 0, 0, 0, 0, 0];
    foreach ($_SESSION['workout_logs'] as $log) {
        $day = date('N', strtotime($log['date'] ?? 'now')) - 1;
        if ($day >= 0 && $day <= 6) {
            $temp_activity[$day] += 45;
        }
    }
    // check ada data real ke tak
    $has_real = false;
    foreach ($temp_activity as $v) {
        if ($v > 0) { $has_real = true; break; }
    }
    if ($has_real) {
        $weekly_activity = $temp_activity; // guna data real
    }
}

// Update steps dari form
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['steps'])) {
    $_SESSION['steps'] = (int)$_POST['steps'];
    if (!isset($_SESSION['chart_data'])) $_SESSION['chart_data'] = $fake_chart_data;
    $_SESSION['chart_data'][4] = round((int)$_POST['steps'] / 20);
    header("Location: dashboard.php");
    exit();
}

// Motivational message
if ($current_steps >= 10000) {
    $motivation = "🎉 Amazing! You've crushed your 10k goal! 🏆";
    $motivation_icon = "fa-crown";
} elseif ($current_steps >= 7500) {
    $motivation = "🌟 So close! Just a few more to go! 💪";
    $motivation_icon = "fa-star";
} elseif ($current_steps >= 5000) {
    $motivation = "👍 Good job! Keep the momentum going! 🚀";
    $motivation_icon = "fa-thumbs-up";
} else {
    $motivation = "💫 Every step counts! Let's get moving! 🏃‍♂️";
    $motivation_icon = "fa-shoe-prints";
}

$total_macros = $protein + $carbs + $fat;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>FitTrack Elite - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { background: linear-gradient(135deg, #0f0c29, #302b63, #24243e); min-height: 100vh; font-family: 'Poppins', sans-serif; }
        .glass-card { background: rgba(0,0,0,0.5); backdrop-filter: blur(12px); border-radius: 20px; border: 1px solid rgba(255,255,255,0.1); padding: 20px; margin-bottom: 20px; }
        .dashboard-sync-container { display: flex; gap: 10px; }
        .dashboard-sync-input { flex: 1; background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); border-radius: 12px; padding: 12px; color: white; }
        .dashboard-sync-btn { background: linear-gradient(135deg, #ff00ff, #8b00ff); border: none; border-radius: 12px; padding: 12px 25px; color: white; font-weight: bold; cursor: pointer; }
        .dashboard-badge-neon { background: linear-gradient(135deg, #ff00ff, #8b00ff); padding: 5px 15px; border-radius: 20px; display: inline-block; }
        .progress { background: rgba(255,255,255,0.1); border-radius: 10px; }
        .progress-bar { background: linear-gradient(90deg, #ff00ff, #ff1493); border-radius: 10px; }
        .text-white { color: white; }
        .text-white-50 { color: rgba(255,255,255,0.5); }
        .text-cyan { color: #00f0ff; }
        .text-magenta { color: #ff00ff; }
        .text-green { color: #00ff88; }
        .chart-container { height: 300px; width: 100%; position: relative; }
        .bar-chart-container { height: 320px; width: 100%; position: relative; }
        .pie-chart-container { max-width: 280px; margin: 0 auto; height: 220px; position: relative; }
        .legend { display: flex; justify-content: center; gap: 20px; margin-top: 15px; flex-wrap: wrap; }
        .legend-item { display: flex; align-items: center; gap: 8px; font-size: 12px; color: rgba(255,255,255,0.7); }
        .legend-color { width: 12px; height: 12px; border-radius: 50%; }
        .dashboard-metric-icon { width: 45px; height: 45px; border-radius: 12px; display: flex; align-items: center; justify-content: center; }
        .dashboard-bg-cyan { background: linear-gradient(135deg, #00ffff, #00bfff); }
        .dashboard-bg-pink { background: linear-gradient(135deg, #ff00ff, #ff1493); }
        .dashboard-bg-green { background: linear-gradient(135deg, #00ff88, #00cc66); }
        .dashboard-border-cyan { border-left: 3px solid #00ffff; }
        .dashboard-border-magenta { border-left: 3px solid #ff00ff; }
        .dashboard-border-green { border-left: 3px solid #00ff88; }
        .info-badge { background: rgba(0, 240, 255, 0.15); border-radius: 20px; padding: 4px 12px; font-size: 11px; color: #00f0ff; text-decoration: none; }
        .info-badge:hover { background: rgba(0, 240, 255, 0.3); color: white; }
    </style>
</head>
<body class="app-body">

    <?php include 'includes/navbar.php'; ?>

    <div class="container-fluid px-5 mt-4">
        <!-- Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <div>
                        <h2 class="text-white fw-bold display-6 mb-0">
                            <i class="fa-solid fa-heartbeat text-magenta me-3"></i>
                            Fitness Dashboard
                        </h2>
                        <p class="text-white-50 mt-2">
                            <i class="fa-solid fa-bolt text-warning me-2"></i>
                            Welcome back, <span class="text-magenta fw-bold"><?= ucfirst($_SESSION['user']) ?></span>! 🔥
                        </p>
                    </div>
                    <div class="glass-card px-4 py-3">
                        <div class="d-flex align-items-center gap-3">
                            <i class="fa-solid <?= $motivation_icon ?> fa-2x text-warning"></i>
                            <span class="text-white fw-semibold"><?= $motivation ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- ROW 1: LINE CHART - Calories -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="glass-card">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="text-white-50 small mb-0">
                            <i class="fa-solid fa-chart-line me-2"></i>CALORIES BURNED (WEEKLY)
                        </h6>
                        <span class="dashboard-badge-neon">
                            <i class="fa-solid fa-fire me-2"></i><?= $burned_today ?> kcal Today
                        </span>
                    </div>
                    <div class="chart-container">
                        <canvas id="caloriesChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- ROW 2: PIE CHART + STEPS -->
        <div class="row mb-4">
            <div class="col-md-5">
                <div class="glass-card h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="text-white-50 small mb-0">
                            <i class="fa-solid fa-chart-pie me-2"></i>MACROS DISTRIBUTION
                        </h6>
                        <a href="diet.php" class="info-badge"><i class="fa-solid fa-utensils me-1"></i>Log Meal →</a>
                    </div>
                    <div class="pie-chart-container">
                        <canvas id="macroPieChart"></canvas>
                    </div>
                    <div class="legend">
                        <div class="legend-item"><div class="legend-color" style="background: #ff00ff;"></div> Protein (<?= $protein ?>g)</div>
                        <div class="legend-item"><div class="legend-color" style="background: #00f0ff;"></div> Carbs (<?= $carbs ?>g)</div>
                        <div class="legend-item"><div class="legend-color" style="background: #ffcc00;"></div> Fat (<?= $fat ?>g)</div>
                    </div>
                    <div class="text-center mt-2"><small class="text-white-50">Total: <?= $total_macros ?>g</small></div>
                </div>
            </div>
            <div class="col-md-7">
                <div class="glass-card">
                    <form method="POST">
                        <div class="dashboard-sync-container">
                            <i class="fa-solid fa-person-walking fa-lg text-cyan me-2"></i>
                            <input type="number" name="steps" class="dashboard-sync-input" value="<?= $current_steps ?>" placeholder="Enter today's steps...">
                            <button type="submit" class="dashboard-sync-btn">
                                <i class="fa-solid fa-cloud-arrow-up me-2"></i>Sync Data
                            </button>
                        </div>
                    </form>
                    <div class="mt-4">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-white-50 small">Steps Progress</span>
                            <span class="text-white fw-bold"><?= number_format($current_steps) ?> / 10,000</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar" style="width: <?= $step_perc ?>%"></div>
                        </div>
                        <div class="text-center mt-2">
                            <small class="text-white-50"><i class="fa-solid fa-bolt me-1 text-warning"></i><?= round($step_perc) ?>% Complete</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ROW 3: BAR CHART - Weekly Activity -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="glass-card">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="text-white-50 small mb-0">
                            <i class="fa-solid fa-chart-column me-2"></i>WEEKLY ACTIVITY (Minutes)
                        </h6>
                        <a href="workouts.php" class="info-badge"><i class="fa-solid fa-dumbbell me-1"></i>Log Workout →</a>
                    </div>
                    <div class="bar-chart-container">
                        <canvas id="weeklyBarChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- ROW 4: Workout, Meal, Stats -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="glass-card dashboard-border-cyan h-100">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <small class="text-cyan fw-bold"><i class="fa-solid fa-dumbbell me-1"></i> WORKOUT SCHEDULE</small>
                            <h5 class="text-white mt-2 mb-1">Push Day: Chest & Tri</h5>
                            <small class="text-white-50"><i class="fa-regular fa-clock me-1"></i>4 exercises remaining</small>
                        </div>
                        <div class="dashboard-metric-icon dashboard-bg-cyan"><i class="fa-solid fa-dumbbell text-white"></i></div>
                    </div>
                    <div class="mt-3"><div class="progress" style="height: 5px;"><div class="progress-bar dashboard-bg-cyan" style="width: 60%"></div></div></div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="glass-card dashboard-border-magenta h-100">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <small class="text-magenta fw-bold"><i class="fa-solid fa-utensils me-1"></i> MEAL REMINDER</small>
                            <h5 class="text-white mt-2 mb-1">Post-Workout Meal</h5>
                            <small class="text-white-50"><i class="fa-regular fa-bell me-1"></i>Scheduled at 18:30</small>
                        </div>
                        <div class="dashboard-metric-icon dashboard-bg-pink"><i class="fa-solid fa-apple-alt text-white"></i></div>
                    </div>
                    <div class="mt-3"><div class="progress" style="height: 5px;"><div class="progress-bar dashboard-bg-pink" style="width: 75%"></div></div></div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="glass-card dashboard-border-green h-100">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <small class="text-green fw-bold"><i class="fa-solid fa-chart-simple me-1"></i> QUICK STATS</small>
                            <div class="mt-2">
                                <div class="d-flex justify-content-between mb-2"><span class="text-white-50 small">🔥 Calories Burned</span><span class="text-white fw-bold"><?= $burned_today ?> kcal</span></div>
                                <div class="d-flex justify-content-between mb-2"><span class="text-white-50 small">📍 Distance</span><span class="text-white fw-bold"><?= round($current_steps * 0.0008, 2) ?> km</span></div>
                                <div class="d-flex justify-content-between"><span class="text-white-50 small">⏱️ Active Minutes</span><span class="text-white fw-bold"><?= round($current_steps / 100) ?> min</span></div>
                            </div>
                        </div>
                        <div class="dashboard-metric-icon dashboard-bg-green"><i class="fa-solid fa-chart-line text-white"></i></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ROW 5: Quote & Badges -->
        <div class="row">
            <div class="col-md-6">
                <div class="glass-card dashboard-border-green">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-3">
                            <i class="fa-solid fa-quote-left fa-2x text-green"></i>
                            <div>
                                <small class="text-white-50 d-block">Daily Quote</small>
                                <span class="text-white fst-italic">"The only bad workout is the one that didn't happen!"</span>
                            </div>
                        </div>
                        <i class="fa-solid fa-arrow-right text-green fa-lg"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="glass-card d-flex justify-content-around align-items-center">
                    <div class="text-center"><div class="dashboard-metric-icon dashboard-bg-pink mx-auto mb-2" style="width: 40px; height: 40px;"><i class="fa-solid fa-fire fa-lg"></i></div><small class="text-white-50">Calorie Burner</small></div>
                    <div class="text-center"><div class="dashboard-metric-icon dashboard-bg-cyan mx-auto mb-2" style="width: 40px; height: 40px;"><i class="fa-solid fa-droplet fa-lg"></i></div><small class="text-white-50">Hydration</small></div>
                    <div class="text-center"><div class="dashboard-metric-icon dashboard-bg-green mx-auto mb-2" style="width: 40px; height: 40px;"><i class="fa-solid fa-heart fa-lg"></i></div><small class="text-white-50">Heart Rate</small></div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Data dari PHP
        const caloriesData = <?= json_encode($chart_data) ?>;
        const protein = <?= $protein ?>;
        const carbs = <?= $carbs ?>;
        const fat = <?= $fat ?>;
        const weeklyData = <?= json_encode($weekly_activity) ?>;

        console.log("Dashboard Data:", {caloriesData, protein, carbs, fat, weeklyData});

        // 1. LINE CHART
        const ctx = document.getElementById('caloriesChart').getContext('2d');
        const gradient = ctx.createLinearGradient(0, 0, 0, 300);
        gradient.addColorStop(0, 'rgba(255, 0, 255, 0.4)');
        gradient.addColorStop(1, 'rgba(255, 0, 255, 0.02)');
        
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['MON', 'TUE', 'WED', 'THU', 'FRI', 'SAT', 'SUN'],
                datasets: [{
                    data: caloriesData,
                    borderColor: '#ff00ff',
                    borderWidth: 3,
                    tension: 0.4,
                    fill: true,
                    backgroundColor: gradient,
                    pointRadius: 6,
                    pointBackgroundColor: '#ffffff',
                    pointBorderColor: '#ff00ff'
                }]
            },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } }
        });

        // 2. PIE CHART
        const pieCtx = document.getElementById('macroPieChart').getContext('2d');
        new Chart(pieCtx, {
            type: 'pie',
            data: {
                labels: ['Protein', 'Carbs', 'Fat'],
                datasets: [{
                    data: [protein, carbs, fat],
                    backgroundColor: ['#ff00ff', '#00f0ff', '#ffcc00'],
                    borderWidth: 0,
                    hoverOffset: 10
                }]
            },
            options: { responsive: true, maintainAspectRatio: true, plugins: { legend: { display: false } } }
        });

        // 3. BAR CHART - Weekly Activity
        const barCtx = document.getElementById('weeklyBarChart').getContext('2d');
        new Chart(barCtx, {
            type: 'bar',
            data: {
                labels: ['MON', 'TUE', 'WED', 'THU', 'FRI', 'SAT', 'SUN'],
                datasets: [{
                    label: 'Activity (minutes)',
                    data: weeklyData,
                    backgroundColor: 'rgba(0, 240, 255, 0.7)',
                    borderColor: '#00f0ff',
                    borderWidth: 2,
                    borderRadius: 8,
                    hoverBackgroundColor: 'rgba(255, 0, 255, 0.8)'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, grid: { color: 'rgba(255,255,255,0.1)' }, ticks: { color: '#aaa' } },
                    x: { grid: { display: false }, ticks: { color: '#aaa', font: { weight: 'bold' } } }
                }
            }
        });
        
        console.log("✅ Dashboard loaded - Fake data shown, will update when user logs data!");
    </script>
</body>
</html>