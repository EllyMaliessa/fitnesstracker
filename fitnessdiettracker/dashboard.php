<?php
date_default_timezone_set("Asia/Kuala_Lumpur");
session_start();
if (!isset($_SESSION['user'])) { header("Location: index.php"); exit(); }

// Data from diet page
if (!isset($_SESSION['protein'])) $_SESSION['protein'] = 0;
if (!isset($_SESSION['carbs'])) $_SESSION['carbs'] = 0;
if (!isset($_SESSION['fat'])) $_SESSION['fat'] = 0;

// Data from workout page
if (!isset($_SESSION['workout_logs'])) $_SESSION['workout_logs'] = [];

// Count weekly activity minutes from workout logs
$weekly_activity = [
    'MON' => 0, 'TUE' => 0, 'WED' => 0, 'THU' => 0, 'FRI' => 0, 'SAT' => 0, 'SUN' => 0
];

$day_map = [
    'Monday' => 'MON', 'Tuesday' => 'TUE', 'Wednesday' => 'WED',
    'Thursday' => 'THU', 'Friday' => 'FRI', 'Saturday' => 'SAT', 'Sunday' => 'SUN'
];

foreach ($_SESSION['workout_logs'] as $log) {
    $day_name = date('l', strtotime($log['date'] ?? 'now'));
    $day_key = $day_map[$day_name] ?? 'MON';
    $weekly_activity[$day_key] += 45;
}

// Steps and calories section
if (!isset($_SESSION['steps'])) $_SESSION['steps'] = 1000;
$burned_today = round($_SESSION['steps'] / 20);

if (!isset($_SESSION['chart_data'])) { 
    $_SESSION['chart_data'] = [300, 450, 200, 600, $burned_today, 700, 400]; 
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['steps'])) {
    $_SESSION['steps'] = (int)$_POST['steps'];
    $_SESSION['chart_data'][4] = round($_SESSION['steps'] / 20);
    header("Location: dashboard.php");
    exit();
}

$step_perc = min(($_SESSION['steps'] / 10000) * 100, 100);

if ($_SESSION['steps'] >= 10000) {
    $motivation = "🎉 Amazing! You've crushed your 10k goal! 🏆";
    $motivation_icon = "fa-crown";
} elseif ($_SESSION['steps'] >= 7500) {
    $motivation = "🌟 So close! Just a few more to go! 💪";
    $motivation_icon = "fa-star";
} elseif ($_SESSION['steps'] >= 5000) {
    $motivation = "👍 Good job! Keep the momentum going! 🚀";
    $motivation_icon = "fa-thumbs-up";
} else {
    $motivation = "💫 Every step counts! Let's get moving! 🏃‍♂️";
    $motivation_icon = "fa-shoe-prints";
}

$total_macros = $_SESSION['protein'] + $_SESSION['carbs'] + $_SESSION['fat'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>FitTrack Elite - Your Fitness Journey</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .dashboard-pie-container { max-width: 220px; margin: 0 auto; }
        .dashboard-legend { display: flex; justify-content: center; gap: 15px; margin-top: 15px; flex-wrap: wrap; }
        .dashboard-legend-item { display: flex; align-items: center; gap: 6px; font-size: 0.7rem; }
        .dashboard-legend-color { width: 10px; height: 10px; border-radius: 50%; }
        .dashboard-bar-container { height: 200px; position: relative; }
        .dashboard-info-badge { background: rgba(0, 240, 255, 0.15); border-radius: 20px; padding: 5px 12px; font-size: 0.7rem; color: #00f0ff; text-decoration: none; display: inline-block; }
        .dashboard-info-badge:hover { background: rgba(0, 240, 255, 0.3); color: white; }
    </style>
</head>
<body class="app-body">
    <?php include 'includes/navbar.php'; ?>

    <div class="container-fluid px-5 mt-4">
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <div>
                        <h2 class="text-white fw-bold display-6 mb-0">
                            <i class="fa-solid fa-heartbeat dashboard-text-magenta me-3"></i>
                            Fitness Dashboard
                        </h2>
                        <p class="text-white-50 mt-2">
                            <i class="fa-solid fa-bolt text-warning me-2"></i>
                            Welcome back, <span class="dashboard-text-magenta fw-bold"><?= ucfirst($_SESSION['user']) ?></span>! 🔥
                        </p>
                    </div>
                    <div class="dashboard-glass-card px-4 py-3">
                        <div class="d-flex align-items-center gap-3">
                            <i class="fa-solid <?= $motivation_icon ?> fa-2x text-warning"></i>
                            <span class="text-white fw-semibold"><?= $motivation ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row g-4 mb-4">
            <div class="col-lg-8">
                <div class="dashboard-glass-card p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h6 class="text-white-50 small mb-1">
                                <i class="fa-solid fa-chart-line me-2"></i>CALORIES BURNED (WEEKLY)
                            </h6>
                        </div>
                        <span class="dashboard-badge-neon">
                            <i class="fa-solid fa-fire me-2"></i><?= $burned_today ?> kcal Today
                        </span>
                    </div>
                    <div class="dashboard-chart-height">
                        <canvas id="caloriesChart"></canvas>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="dashboard-glass-card p-4 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="text-white-50 small mb-0">
                            <i class="fa-solid fa-chart-pie me-2"></i>MACROS DISTRIBUTION
                        </h6>
                        <a href="diet.php" class="dashboard-info-badge">
                            <i class="fa-solid fa-utensils me-1"></i>Log Meal →
                        </a>
                    </div>
                    <div class="dashboard-pie-container">
                        <canvas id="macroPieChart" width="200" height="200"></canvas>
                    </div>
                    <div class="dashboard-legend">
                        <div class="dashboard-legend-item">
                            <div class="dashboard-legend-color" style="background: #ff00ff;"></div>
                            <span class="text-white-50">Protein (<?= $_SESSION['protein'] ?>g)</span>
                        </div>
                        <div class="dashboard-legend-item">
                            <div class="dashboard-legend-color" style="background: #00f0ff;"></div>
                            <span class="text-white-50">Carbs (<?= $_SESSION['carbs'] ?>g)</span>
                        </div>
                        <div class="dashboard-legend-item">
                            <div class="dashboard-legend-color" style="background: #ffcc00;"></div>
                            <span class="text-white-50">Fat (<?= $_SESSION['fat'] ?>g)</span>
                        </div>
                    </div>
                    <div class="text-center mt-2">
                        <small class="text-white-50">Total: <?= $total_macros ?>g</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-lg-5">
                <div class="dashboard-glass-card p-4">
                    <form method="POST">
                        <div class="dashboard-sync-container">
                            <i class="fa-solid fa-person-walking ms-3 fa-lg dashboard-text-cyan"></i>
                            <input type="number" name="steps" class="dashboard-sync-input" value="<?= $_SESSION['steps'] ?>" placeholder="Enter today's steps...">
                            <button type="submit" class="dashboard-sync-btn">
                                <i class="fa-solid fa-cloud-arrow-up me-2"></i>Sync Data
                            </button>
                        </div>
                    </form>
                    
                    <div class="mt-4">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-white-50 small">Steps Progress</span>
                            <span class="text-white fw-bold"><?= number_format($_SESSION['steps']) ?> / 10,000</span>
                        </div>
                        <div class="progress" style="height: 8px; background: rgba(255,255,255,0.1); border-radius: 10px;">
                            <div class="progress-bar dashboard-progress-bar" style="width: <?= $step_perc ?>%"></div>
                        </div>
                        <div class="text-center mt-2">
                            <small class="text-white-50">
                                <i class="fa-solid fa-bolt me-1 text-warning"></i>
                                <?= round($step_perc) ?>% Complete
                            </small>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-7">
                <div class="dashboard-glass-card p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="text-white-50 small mb-0">
                            <i class="fa-solid fa-chart-column me-2"></i>WEEKLY ACTIVITY (Minutes)
                        </h6>
                        <a href="workouts.php" class="dashboard-info-badge">
                            <i class="fa-solid fa-dumbbell me-1"></i>Log Workout →
                        </a>
                    </div>
                    <div class="dashboard-bar-container">
                        <canvas id="weeklyBarChart" height="200"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="dashboard-glass-card p-4 dashboard-border-cyan h-100">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <small class="dashboard-text-cyan fw-bold"><i class="fa-solid fa-dumbbell me-1"></i> WORKOUT SCHEDULE</small>
                            <h5 class="text-white mt-2 mb-1">Push Day: Chest & Tri</h5>
                            <small class="text-white-50"><i class="fa-regular fa-clock me-1"></i>4 exercises remaining</small>
                        </div>
                        <div class="dashboard-metric-icon dashboard-bg-cyan" style="width: 45px; height: 45px;"><i class="fa-solid fa-dumbbell"></i></div>
                    </div>
                    <div class="mt-3">
                        <div class="progress" style="height: 5px; background: rgba(0,255,255,0.2);">
                            <div class="progress-bar dashboard-bg-cyan" style="width: 60%"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="dashboard-glass-card p-4 dashboard-border-magenta h-100">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <small class="dashboard-text-magenta fw-bold"><i class="fa-solid fa-utensils me-1"></i> MEAL REMINDER</small>
                            <h5 class="text-white mt-2 mb-1">Post-Workout Meal</h5>
                            <small class="text-white-50"><i class="fa-regular fa-bell me-1"></i>Scheduled at 18:30</small>
                        </div>
                        <div class="dashboard-metric-icon dashboard-bg-pink" style="width: 45px; height: 45px;"><i class="fa-solid fa-apple-alt"></i></div>
                    </div>
                    <div class="mt-3">
                        <div class="progress" style="height: 5px; background: rgba(255,0,255,0.2);">
                            <div class="progress-bar dashboard-bg-pink-gradient" style="width: 75%"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="dashboard-glass-card p-4 dashboard-border-green h-100">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <small class="dashboard-text-green fw-bold"><i class="fa-solid fa-chart-simple me-1"></i> QUICK STATS</small>
                            <div class="mt-2">
                                <div class="d-flex justify-content-between mb-2"><span class="text-white-50 small">🔥 Calories Burned</span><span class="text-white fw-bold"><?= $burned_today ?> kcal</span></div>
                                <div class="d-flex justify-content-between mb-2"><span class="text-white-50 small">📍 Distance</span><span class="text-white fw-bold"><?= round($_SESSION['steps'] * 0.0008, 2) ?> km</span></div>
                                <div class="d-flex justify-content-between"><span class="text-white-50 small">⏱️ Active Minutes</span><span class="text-white fw-bold"><?= round($_SESSION['steps'] / 100) ?> min</span></div>
                            </div>
                        </div>
                        <div class="dashboard-metric-icon dashboard-bg-green" style="width: 45px; height: 45px;"><i class="fa-solid fa-chart-line"></i></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mt-2">
            <div class="col-md-6">
                <div class="dashboard-glass-card p-3 dashboard-border-green">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-3">
                            <i class="fa-solid fa-quote-left fa-2x dashboard-text-green"></i>
                            <div>
                                <small class="text-white-50 d-block">Daily Quote</small>
                                <span class="text-white fst-italic">"The only bad workout is the one that didn't happen!"</span>
                            </div>
                        </div>
                        <i class="fa-solid fa-arrow-right dashboard-text-green fa-lg"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="dashboard-glass-card p-3 d-flex justify-content-around align-items-center">
                    <div class="text-center"><div class="dashboard-metric-icon dashboard-bg-pink mx-auto mb-2" style="width: 40px; height: 40px;"><i class="fa-solid fa-fire fa-lg"></i></div><small class="text-white-50">Calorie Burner</small></div>
                    <div class="text-center"><div class="dashboard-metric-icon dashboard-bg-cyan mx-auto mb-2" style="width: 40px; height: 40px;"><i class="fa-solid fa-droplet fa-lg"></i></div><small class="text-white-50">Hydration</small></div>
                    <div class="text-center"><div class="dashboard-metric-icon dashboard-bg-green mx-auto mb-2" style="width: 40px; height: 40px;"><i class="fa-solid fa-heart fa-lg"></i></div><small class="text-white-50">Heart Rate</small></div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const caloriesData = <?= json_encode($_SESSION['chart_data']) ?>;
        const protein = <?= $_SESSION['protein'] ?>;
        const carbs = <?= $_SESSION['carbs'] ?>;
        const fat = <?= $_SESSION['fat'] ?>;
        const weeklyData = [<?= $weekly_activity['MON'] ?>, <?= $weekly_activity['TUE'] ?>, <?= $weekly_activity['WED'] ?>, <?= $weekly_activity['THU'] ?>, <?= $weekly_activity['FRI'] ?>, <?= $weekly_activity['SAT'] ?>, <?= $weekly_activity['SUN'] ?>];
        
        const ctx = document.getElementById('caloriesChart').getContext('2d');
        const gradient = ctx.createLinearGradient(0, 0, 0, 380);
        gradient.addColorStop(0, 'rgba(255, 0, 255, 0.4)');
        gradient.addColorStop(1, 'rgba(255, 0, 255, 0.02)');
        
        new Chart(ctx, {
            type: 'line',
            data: { labels: ['MON', 'TUE', 'WED', 'THU', 'FRI', 'SAT', 'SUN'], datasets: [{ data: caloriesData, borderColor: '#ff00ff', borderWidth: 4, tension: 0.4, fill: true, backgroundColor: gradient, pointRadius: 7, pointHoverRadius: 10, pointBackgroundColor: '#ffffff', pointBorderColor: '#ff00ff', pointBorderWidth: 3 }] },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { grid: { color: 'rgba(255,255,255,0.05)' }, ticks: { color: '#888' } }, x: { grid: { display: false }, ticks: { color: '#888' } } } }
        });
        
        const pieCtx = document.getElementById('macroPieChart').getContext('2d');
        new Chart(pieCtx, { type: 'pie', data: { labels: ['Protein', 'Carbs', 'Fat'], datasets: [{ data: [protein, carbs, fat], backgroundColor: ['#ff00ff', '#00f0ff', '#ffcc00'], borderWidth: 0, hoverOffset: 10 }] }, options: { responsive: true, maintainAspectRatio: true, plugins: { legend: { display: false } } } });
        
        const barCtx = document.getElementById('weeklyBarChart').getContext('2d');
        new Chart(barCtx, { type: 'bar', data: { labels: ['MON', 'TUE', 'WED', 'THU', 'FRI', 'SAT', 'SUN'], datasets: [{ label: 'Activity (minutes)', data: weeklyData, backgroundColor: 'rgba(0, 240, 255, 0.6)', borderColor: '#00f0ff', borderWidth: 1, borderRadius: 8, hoverBackgroundColor: 'rgba(255, 0, 255, 0.8)' }] }, options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { grid: { color: 'rgba(255,255,255,0.05)' }, ticks: { color: '#888' } }, x: { grid: { display: false }, ticks: { color: '#888' } } } } });
    </script>
</body>
</html>
