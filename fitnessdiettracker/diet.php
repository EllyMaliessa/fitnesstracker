<?php
session_start();

// 1. Security Check
if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

// --- DATABASE MAKANAN (HARDCODED) ---
$food_db = [
    "Chicken Nasi Lemak" => ["p" => 25, "c" => 65, "f" => 20, "cal" => 540],
    "Grilled Salmon Bowl" => ["p" => 35, "c" => 40, "f" => 15, "cal" => 435],
    "Egg Sandwich" => ["p" => 15, "c" => 30, "f" => 10, "cal" => 270],
    "Oatmeal & Fruits" => ["p" => 10, "c" => 45, "f" => 5, "cal" => 265],
    "Beef Steak" => ["p" => 45, "c" => 0, "f" => 25, "cal" => 405],
    "Greek Yogurt Bowl" => ["p" => 20, "c" => 15, "f" => 5, "cal" => 185],
    "Vegan Buddha Bowl" => ["p" => 18, "c" => 55, "f" => 12, "cal" => 400],
    "Tuna Wrap" => ["p" => 28, "c" => 35, "f" => 10, "cal" => 342],
    "Protein Shake" => ["p" => 30, "c" => 10, "f" => 5, "cal" => 205],
    "Sweet Potato & Eggs" => ["p" => 22, "c" => 40, "f" => 14, "cal" => 374]
];

// --- DAILY SUGGESTION LOGIC ---
$suggestions = [
    ["name" => "🥑 Avocado Toast", "text" => "Healthy fats for sustained brain power!", "icon" => "fa-bread-slice"],
    ["name" => "🥗 Quinoa Salad", "text" => "Light, refreshing, and high in fiber.", "icon" => "fa-leaf"],
    ["name" => "🍗 Steamed Broccoli & Chicken", "text" => "The classic lean & clean muscle builder.", "icon" => "fa-dumbbell"],
    ["name" => "🍓 Berry Protein Smoothie", "text" => "Perfect post-workout recovery meal.", "icon" => "fa-apple-alt"],
    ["name" => "🍠 Roasted Sweet Potato", "text" => "Complex carbs for sustained energy.", "icon" => "fa-carrot"]
];
$pick = $suggestions[array_rand($suggestions)];

// 2. Set default Macro Goals
if (!isset($_SESSION['protein'])) $_SESSION['protein'] = 0;
if (!isset($_SESSION['carbs'])) $_SESSION['carbs'] = 0;
if (!isset($_SESSION['fat'])) $_SESSION['fat'] = 0;
if (!isset($_SESSION['calories'])) $_SESSION['calories'] = 0;
if (!isset($_SESSION['meal_history'])) $_SESSION['meal_history'] = [];

// 3. Logic update macros
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $meal_name = "";
    $meal_time = $_POST['meal_time'] ?? 'Snack';
    
    if (!empty($_POST['food_select'])) {
        $selected = $_POST['food_select'];
        $p = $food_db[$selected]['p'];
        $c = $food_db[$selected]['c'];
        $f = $food_db[$selected]['f'];
        $cal = $food_db[$selected]['cal'];
        $meal_name = $selected;
        
        $_SESSION['protein'] += $p;
        $_SESSION['carbs'] += $c;
        $_SESSION['fat'] += $f;
        $_SESSION['calories'] += $cal;
    } else {
        $p = (int)($_POST['protein_input'] ?? 0);
        $c = (int)($_POST['carbs_input'] ?? 0);
        $f = (int)($_POST['fat_input'] ?? 0);
        $meal_name = $_POST['meal_name'] ?? 'Custom Meal';
        
        $_SESSION['protein'] += $p;
        $_SESSION['carbs'] += $c;
        $_SESSION['fat'] += $f;
        $_SESSION['calories'] += ($p * 4) + ($c * 4) + ($f * 9);
    }
    
    // Save to history
    array_unshift($_SESSION['meal_history'], [
        'name' => $meal_name,
        'time' => $meal_time,
        'protein' => $p,
        'carbs' => $c,
        'fat' => $f,
        'calories' => ($p * 4) + ($c * 4) + ($f * 9),
        'timestamp' => date('H:i')
    ]);
    $_SESSION['meal_history'] = array_slice($_SESSION['meal_history'], 0, 10);
    
    header("Location: diet.php");
    exit();
}

// 4. Reset Logic
if (isset($_GET['reset'])) {
    $_SESSION['protein'] = 0;
    $_SESSION['carbs'] = 0;
    $_SESSION['fat'] = 0;
    $_SESSION['calories'] = 0;
    $_SESSION['meal_history'] = [];
    header("Location: diet.php");
    exit();
}

// 5. Calculate Percentages (Goals: 130P, 200C, 65F, 1900Cal)
$prot_perc = min(($_SESSION['protein'] / 130) * 100, 100);
$carb_perc = min(($_SESSION['carbs'] / 200) * 100, 100);
$fat_perc = min(($_SESSION['fat'] / 65) * 100, 100);
$cal_perc = min(($_SESSION['calories'] / 1900) * 100, 100);

// Calculate remaining
$remaining_prot = max(130 - $_SESSION['protein'], 0);
$remaining_carbs = max(200 - $_SESSION['carbs'], 0);
$remaining_fat = max(65 - $_SESSION['fat'], 0);
$remaining_cal = max(1900 - $_SESSION['calories'], 0);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Diet & Nutrition - FitTrack Elite</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* IMPORTANT: Background with GYM IMAGE - KEKAL */
        .app-body {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.85)), 
                        url('assets/bg-gym.jpg') no-repeat center center fixed !important;
            background-size: cover !important;
            min-height: 100vh !important;
        }
        
        /* Glass Card Styling */
        .glass-card {
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(12px);
            border-radius: 20px;
            border: 1px solid rgba(0, 240, 255, 0.3);
            transition: all 0.3s;
        }
        
        .glass-card:hover {
            transform: translateY(-3px);
            border-color: #ff00ff;
            box-shadow: 0 5px 20px rgba(255, 0, 255, 0.2);
        }
        
        /* Text Colors - CERAH */
        .text-white {
            color: #ffffff !important;
        }
        
        .text-white-50 {
            color: rgba(255, 255, 255, 0.85) !important;  /* LEBIH CERAH */
        }
        
        .text-cyan {
            color: #00f0ff !important;
        }
        
        .bg-white-5 {
            background: rgba(255, 255, 255, 0.1) !important;
        }
        
        /* Macro card numbers - BESAR & TERANG */
        .macro-number {
            font-size: 2rem;
            font-weight: 800;
            color: white !important;
            margin-bottom: 5px;
        }
        
        /* Progress bar */
        .progress {
            background: rgba(255, 255, 255, 0.15) !important;
            border-radius: 10px;
        }
        
        .bg-cyan-gradient {
            background: linear-gradient(90deg, #00f0ff, #0088ff);
        }
        
        /* Badge neon */
        .badge-neon-cyan {
            background: rgba(0, 240, 255, 0.2);
            color: #00f0ff;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            border: 1px solid rgba(0, 240, 255, 0.4);
        }
        
        /* Input fields */
        .glass-input {
            background: rgba(20, 20, 40, 0.9) !important;
            border: 1px solid rgba(0, 240, 255, 0.4) !important;
            color: white !important;
            border-radius: 12px !important;
            padding: 12px 15px !important;
        }
        
        .glass-input:focus {
            background: rgba(30, 30, 60, 0.95) !important;
            border-color: #ff00ff !important;
            box-shadow: 0 0 15px rgba(255, 0, 255, 0.3);
            outline: none;
        }
        
        .glass-input::placeholder {
            color: rgba(255, 255, 255, 0.5) !important;
        }
        
        /* Select dropdown */
        .form-select {
            background-color: rgba(20, 20, 40, 0.9) !important;
            border: 1px solid rgba(0, 240, 255, 0.4) !important;
            color: white !important;
            cursor: pointer;
        }
        
        .form-select option {
            background: #1a1a2e !important;
            color: #00f0ff !important;
            padding: 10px !important;
        }
        
        /* Button */
        .btn-neon-cyan {
            background: linear-gradient(135deg, #00f0ff, #0088ff);
            border: none;
            padding: 12px;
            border-radius: 12px;
            font-weight: bold;
            color: white;
            transition: all 0.3s;
        }
        
        .btn-neon-cyan:hover {
            transform: scale(1.02);
            box-shadow: 0 0 20px rgba(0, 240, 255, 0.5);
        }
        
        /* Remaining stats - TERANG */
        .remaining-stats {
            font-size: 1.3rem;
            font-weight: 700;
            color: #00f0ff !important;
        }
        
        /* Form labels */
        .form-label {
            color: rgba(255, 255, 255, 0.9) !important;
            font-weight: 600 !important;
            margin-bottom: 8px !important;
        }
        
        /* History items */
        .history-item {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 12px;
            padding: 12px;
            margin-bottom: 10px;
            transition: all 0.3s;
            border-left: 3px solid #00f0ff;
        }
        
        .history-item:hover {
            background: rgba(0, 240, 255, 0.1);
            transform: translateX(5px);
        }
        
        .border-cyan {
            border: 1px solid rgba(0, 240, 255, 0.3);
        }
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
                            <i class="fa-solid fa-utensils text-cyan me-3"></i>
                            Diet & <span class="text-cyan">Nutrition</span> 🍽️
                        </h2>
                        <p class="text-white-50 mt-2">
                            <i class="fa-solid fa-chart-line me-2 text-cyan"></i>
                            Track your daily intake, <span class="text-cyan fw-bold"><?= ucfirst($_SESSION['user']) ?></span>! 💪
                        </p>
                    </div>
                    <a href="?reset=1" class="btn btn-outline-danger rounded-pill px-4">
                        <i class="fa-solid fa-arrow-rotate-left me-2"></i>Reset Progress 🔄
                    </a>
                </div>
            </div>
        </div>
        
        <div class="row g-4">
            <!-- Left Column - Main Content -->
            <div class="col-lg-7">
                <!-- Macro Goals Section -->
                <div class="glass-card p-4 mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h6 class="text-cyan small fw-bold mb-0">
                            <i class="fa-solid fa-chart-simple me-2"></i>DAILY MACRO GOALS 📊
                        </h6>
                        <span class="badge-neon-cyan">
                            <i class="fa-regular fa-calendar me-1"></i><?= date('d M Y') ?>
                        </span>
                    </div>
                    
                    <div class="row g-3 mb-4">
                        <div class="col-md-3 col-6">
                            <div class="text-center p-3 bg-white-5 rounded-3">
                                <i class="fa-solid fa-dumbbell fa-2x text-cyan mb-2"></i>
                                <div class="macro-number"><?= $_SESSION['protein'] ?></div>
                                <small class="text-white-50">/ 130g Protein 💪</small>
                                <div class="progress mt-2" style="height: 4px;">
                                    <div class="progress-bar bg-cyan-gradient" style="width: <?= $prot_perc ?>%"></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="text-center p-3 bg-white-5 rounded-3">
                                <i class="fa-solid fa-bread-slice fa-2x text-cyan mb-2"></i>
                                <div class="macro-number"><?= $_SESSION['carbs'] ?></div>
                                <small class="text-white-50">/ 200g Carbs 🍞</small>
                                <div class="progress mt-2" style="height: 4px;">
                                    <div class="progress-bar bg-cyan-gradient" style="width: <?= $carb_perc ?>%"></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="text-center p-3 bg-white-5 rounded-3">
                                <i class="fa-solid fa-oil-can fa-2x text-cyan mb-2"></i>
                                <div class="macro-number"><?= $_SESSION['fat'] ?></div>
                                <small class="text-white-50">/ 65g Fat 🧈</small>
                                <div class="progress mt-2" style="height: 4px;">
                                    <div class="progress-bar bg-cyan-gradient" style="width: <?= $fat_perc ?>%"></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="text-center p-3 bg-white-5 rounded-3">
                                <i class="fa-solid fa-fire fa-2x text-warning mb-2"></i>
                                <div class="macro-number"><?= $_SESSION['calories'] ?></div>
                                <small class="text-white-50">/ 1900 kcal 🔥</small>
                                <div class="progress mt-2" style="height: 4px;">
                                    <div class="progress-bar bg-cyan-gradient" style="width: <?= $cal_perc ?>%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Remaining Summary - CERAH -->
                    <div class="row g-2 pt-3 border-top" style="border-color: rgba(255,255,255,0.15);">
                        <div class="col text-center">
                            <small class="text-white-50 d-block">💪 Remaining Protein</small>
                            <span class="remaining-stats"><?= $remaining_prot ?>g</span>
                        </div>
                        <div class="col text-center">
                            <small class="text-white-50 d-block">🍞 Remaining Carbs</small>
                            <span class="remaining-stats"><?= $remaining_carbs ?>g</span>
                        </div>
                        <div class="col text-center">
                            <small class="text-white-50 d-block">🧈 Remaining Fat</small>
                            <span class="remaining-stats"><?= $remaining_fat ?>g</span>
                        </div>
                        <div class="col text-center">
                            <small class="text-white-50 d-block">🔥 Remaining Calories</small>
                            <span class="remaining-stats"><?= $remaining_cal ?>kcal</span>
                        </div>
                    </div>
                </div>
                
                <!-- Log Meal Form -->
                <div class="glass-card p-4 mb-4">
                    <h6 class="text-cyan small fw-bold mb-3">
                        <i class="fa-solid fa-plus-circle me-2"></i>LOG A MEAL 📝
                    </h6>
                    <form method="POST">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label">📚 Quick Select from Database</label>
                                <select name="food_select" class="form-select glass-input" onchange="this.form.submit()">
                                    <option value="" selected disabled>🔽 -- Pick a meal -- 🔽</option>
                                    <?php foreach($food_db as $name => $macros): ?>
                                        <option value="<?= $name ?>">
                                            🍽️ <?= $name ?> • 💪 <?= $macros['p'] ?>g • 🍞 <?= $macros['c'] ?>g • 🧈 <?= $macros['f'] ?>g • 🔥 <?= $macros['cal'] ?>kcal
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="col-12">
                                <div class="text-center text-white-50 my-2">✨ — OR — ✨</div>
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label">📝 Meal Name</label>
                                <input type="text" name="meal_name" class="form-control glass-input" placeholder="e.g., Chicken Salad 🥗">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">⏰ Meal Time</label>
                                <select name="meal_time" class="form-select glass-input">
                                    <option>🍳 Breakfast 🥐</option>
                                    <option>🥗 Lunch 🥪</option>
                                    <option>🍽️ Dinner 🍷</option>
                                    <option selected>🍎 Snack 🍪</option>
                                </select>
                            </div>
                            
                            <div class="col-md-4">
                                <label class="form-label">💪 Protein (g)</label>
                                <input type="number" name="protein_input" class="form-control glass-input" placeholder="0 g">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">🍞 Carbs (g)</label>
                                <input type="number" name="carbs_input" class="form-control glass-input" placeholder="0 g">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">🧈 Fat (g)</label>
                                <input type="number" name="fat_input" class="form-control glass-input" placeholder="0 g">
                            </div>
                            
                            <div class="col-12 mt-3">
                                <button type="submit" class="btn btn-neon-cyan w-100">
                                    <i class="fa-solid fa-cloud-arrow-up me-2"></i> Log Meal ✅
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Right Column - Sidebar -->
            <div class="col-lg-5">
                <!-- Chef's Suggestion -->
                <div class="glass-card p-4 mb-4 text-center border-cyan">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h6 class="text-cyan small fw-bold mb-0">
                            <i class="fa-solid fa-chef-hat me-2"></i>CHEF'S SUGGESTION 👨‍🍳
                        </h6>
                        <i class="fa-solid fa-<?= $pick['icon'] ?? 'leaf' ?> fa-xl text-cyan"></i>
                    </div>
                    <h5 class="text-white fw-bold mb-2"><?= $pick['name'] ?></h5>
                    <p class="text-white-50 small mb-0">"<?= $pick['text'] ?>"</p>
                </div>
                
                <!-- Today's Meals History -->
                <div class="glass-card p-4 mb-4">
                    <h6 class="text-cyan small fw-bold mb-3">
                        <i class="fa-solid fa-clock-rotate-left me-2"></i>TODAY'S MEALS 📋
                    </h6>
                    <?php if (empty($_SESSION['meal_history'])): ?>
                        <div class="text-center py-4">
                            <i class="fa-solid fa-utensils fa-3x text-white-50 mb-2"></i>
                            <p class="text-white-50 small mb-0">No meals logged yet 😴</p>
                            <p class="text-white-50 small">Add your first meal above! 🍽️</p>
                        </div>
                    <?php else: ?>
                        <?php foreach($_SESSION['meal_history'] as $meal): ?>
                            <div class="history-item">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div>
                                        <span class="fw-bold text-white">🍽️ <?= htmlspecialchars($meal['name']) ?></span>
                                        <br>
                                        <small class="text-white-50">
                                            <i class="fa-regular fa-clock me-1"></i><?= $meal['time'] ?> • <?= $meal['timestamp'] ?>
                                        </small>
                                    </div>
                                    <span class="badge-neon-cyan">🔥 <?= $meal['calories'] ?> kcal</span>
                                </div>
                                <div class="d-flex gap-3 small text-white-50">
                                    <span><i class="fa-solid fa-dumbbell me-1 text-cyan"></i>P:<?= $meal['protein'] ?>g</span>
                                    <span><i class="fa-solid fa-bread-slice me-1 text-cyan"></i>C:<?= $meal['carbs'] ?>g</span>
                                    <span><i class="fa-solid fa-oil-can me-1 text-cyan"></i>F:<?= $meal['fat'] ?>g</span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                
                <!-- Nutrition Tips -->
                <div class="glass-card p-3">
                    <div class="d-flex align-items-center gap-3">
                        <i class="fa-solid fa-lightbulb text-warning fa-2x"></i>
                        <div>
                            <small class="text-white-50 d-block">💡 Nutrition Tip</small>
                            <small class="text-white fst-italic">"Drink water before meals to control portion size! 💧"</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>