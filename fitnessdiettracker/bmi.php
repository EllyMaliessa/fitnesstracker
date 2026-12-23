<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

$bmi = 0;
$message = "";
$color = "";
$icon = "";
$suggestion = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $weight = $_POST['weight'];
    $height = $_POST['height'] / 100; // convert cm to meters
    
    if ($height > 0) {
        $bmi = round($weight / ($height * $height), 1);
        
        if ($bmi < 18.5) {
            $message = "Underweight";
            $color = "#00f0ff"; 
            $icon = "fa-face-frown";
            $suggestion = "🍎 Consider increasing calorie intake with nutrient-rich foods!";
        } else if ($bmi < 25) {
            $message = "Normal Weight";
            $color = "#28a745"; 
            $icon = "fa-face-smile";
            $suggestion = "🌟 Great job! Maintain with balanced diet and regular exercise!";
        } else if ($bmi < 30) {
            $message = "Overweight";
            $color = "#ffc107"; 
            $icon = "fa-face-meh";
            $suggestion = "🎯 Focus on portion control and increase physical activity!";
        } else {
            $message = "Obese";
            $color = "#ff00ff"; 
            $icon = "fa-face-frown";
            $suggestion = "💪 Consult a nutritionist for a personalized weight loss plan!";
        }
    }
}

// BMI Range Data
$bmi_ranges = [
    ['range' => '< 18.5', 'status' => 'Underweight', 'color' => '#00f0ff', 'emoji' => '⚠️'],
    ['range' => '18.5 - 24.9', 'status' => 'Normal', 'color' => '#28a745', 'emoji' => '✅'],
    ['range' => '25 - 29.9', 'status' => 'Overweight', 'color' => '#ffc107', 'emoji' => '📈'],
    ['range' => '> 30', 'status' => 'Obese', 'color' => '#ff00ff', 'emoji' => '🔴']
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BMI Calculator - FitTrack Elite</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* BMI css */
        .bmi-glass-card {
            background: rgba(0, 0, 0, 0.45);
            backdrop-filter: blur(12px);
            border-radius: 24px;
            border: 1px solid rgba(0, 240, 255, 0.2);
            transition: all 0.3s;
            padding: 25px;
            margin-bottom: 25px;
        }
        .bmi-glass-card:hover {
            transform: translateY(-3px);
            border-color: rgba(255, 0, 255, 0.4);
            box-shadow: 0 8px 25px rgba(138, 43, 226, 0.2);
        }
        
        .bmi-icon-wrapper {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, rgba(255,0,255,0.15), rgba(0,240,255,0.1));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
            border: 2px solid rgba(0,240,255,0.3);
        }
        
        .bmi-glass-input {
            background: rgba(255,255,255,0.08) !important;
            border: 1px solid rgba(0,240,255,0.3) !important;
            border-radius: 14px !important;
            color: white !important;
            padding: 12px 15px !important;
            transition: all 0.3s;
        }
        .bmi-glass-input:focus {
            background: rgba(255,255,255,0.12) !important;
            border-color: #ff00ff !important;
            box-shadow: 0 0 15px rgba(255,0,255,0.3);
            outline: none;
        }
        .bmi-glass-input::placeholder {
            color: rgba(255,255,255,0.4);
        }
        
        .bmi-btn-primary {
            background: linear-gradient(135deg, #00f0ff, #0072ff);
            border: none;
            padding: 14px;
            border-radius: 14px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            transition: all 0.3s;
            color: white;
            width: 100%;
        }
        .bmi-btn-primary:hover {
            transform: scale(1.02);
            box-shadow: 0 5px 20px rgba(0,240,255,0.4);
        }
        
        .bmi-result-card {
            background: rgba(255,255,255,0.05);
            border-radius: 20px;
            padding: 20px;
            border: 2px solid;
            transition: all 0.3s;
            animation: fadeInUp 0.6s ease;
        }
        .bmi-result-card:hover {
            transform: scale(1.02);
            background: rgba(255,255,255,0.08);
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .bmi-number {
            font-size: 4rem;
            font-weight: 800;
            letter-spacing: 2px;
            animation: pulse 2s ease-in-out infinite;
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
        
        .bmi-status {
            display: inline-block;
            padding: 6px 20px;
            border-radius: 30px;
            font-weight: 600;
            font-size: 1rem;
            border: 1px solid;
        }
        
        .bmi-range-container {
            background: rgba(255,255,255,0.03);
            border-radius: 16px;
            padding: 15px;
        }
        
        .bmi-range-item {
            padding: 12px 0;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }
        .bmi-range-item:last-child {
            border-bottom: none;
        }
        
        .bmi-range-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            animation: dotPulse 1.5s ease-in-out infinite;
        }
        
        @keyframes dotPulse {
            0%, 100% { opacity: 0.6; transform: scale(1); }
            50% { opacity: 1; transform: scale(1.2); }
        }
        
        .bmi-tip-card {
            background: rgba(255,255,255,0.05);
            border-radius: 16px;
            padding: 15px;
            text-align: center;
            transition: all 0.3s;
            cursor: pointer;
        }
        .bmi-tip-card:hover {
            background: rgba(0,240,255,0.12);
            transform: translateY(-5px);
        }
        
        .text-cyan {
            color: #00f0ff !important;
        }
        .text-magenta {
            color: #ff00ff !important;
        }
        .text-green {
            color: #00ff88 !important;
        }
        .text-yellow {
            color: #ffc107 !important;
        }
        .text-white-50 {
            color: rgba(255, 255, 255, 0.99) !important;
        }
        
        .form-label {
            color: white !important;
            font-weight: 500;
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
                        <h2 class="fw-bold display-6 mb-0">
                            <i class="fa-solid fa-calculator" style="color: #00f0ff; margin-right: 12px;"></i>
                            BMI <span style="color: #00f0ff;">Calculator</span> 📊
                        </h2>
                        <p class="text-white-50 mt-2">
                            <i class="fa-solid fa-heartbeat" style="color: #ff00ff; margin-right: 8px;"></i>
                            Know your body, track your progress, <span style="color: #d580ff; font-weight: bold;"><?= ucfirst($_SESSION['user']) ?></span>! 💪
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            
            <div class="col-lg-6">
                <div class="bmi-glass-card p-4">
                    <div class="text-center mb-4">
                        <div class="bmi-icon-wrapper mb-3">
                            <i class="fa-solid fa-scale-balanced fa-3x" style="color: #00f0ff;"></i>
                        </div>
                        <h4 class="fw-bold" style="background: linear-gradient(135deg, #fff, #00f0ff); -webkit-background-clip: text; background-clip: text; color: transparent;">Calculate Your BMI</h4>
                        <p class="text-white-50 small">Body Mass Index (BMI) is a measure of body fat based on height and weight 📏</p>
                    </div>
                    
                    <form method="POST" id="bmiForm">
                        <div class="mb-4">
                            <label class="form-label mb-2">
                                <i class="fa-solid fa-weight-scale" style="color: #00f0ff; margin-right: 8px;"></i>Weight (kg) ⚖️
                            </label>
                            <input type="number" name="weight" id="weight" class="form-control bmi-glass-input" placeholder="e.g., 70 kg" step="0.1" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label mb-2">
                                <i class="fa-solid fa-ruler-vertical" style="color: #ff00ff; margin-right: 8px;"></i>Height (cm) 📏
                            </label>
                            <input type="number" name="height" id="height" class="form-control bmi-glass-input" placeholder="e.g., 175 cm" step="0.1" required>
                        </div>
                        <button type="submit" class="btn bmi-btn-primary w-100">
                            <i class="fa-solid fa-chart-line me-2"></i>CALCULATE BMI 🎯
                        </button>
                    </form>

                    <?php if ($bmi > 0): ?>
                        <div class="bmi-result-card mt-4" style="border-color: <?= $color ?>;">
                            <div class="text-center">
                                <div class="bmi-result-icon mb-3">
                                    <i class="fa-solid <?= $icon ?> fa-3x" style="color: <?= $color ?>;"></i>
                                </div>
                                <h6 class="text-white-50 small mb-2">🎯 YOUR BMI SCORE</h6>
                                <div class="bmi-number" style="color: <?= $color ?>; text-shadow: 0 0 20px <?= $color ?>;"><?= $bmi ?></div>
                                <div class="bmi-status mt-2" style="background: rgba(<?= hexdec(substr($color,1,2)) ?>, <?= hexdec(substr($color,3,2)) ?>, <?= hexdec(substr($color,5,2)) ?>, 0.15); border-color: <?= $color ?>;">
                                    <span style="color: <?= $color ?>; font-weight: bold;"><?= $message ?></span>
                                </div>
                                <p class="text-white-50 small mt-3 mb-0">
                                    <i class="fa-solid fa-lightbulb" style="color: #ffc107; margin-right: 8px;"></i><?= $suggestion ?>
                                </p>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            
            <div class="col-lg-6">
                <!-- BMI Range Chart -->
                <div class="bmi-glass-card p-4 mb-4">
                    <h6 class="small fw-bold mb-3" style="color: #00f0ff;">
                        <i class="fa-solid fa-chart-simple me-2"></i>BMI RANGE CHART 📊
                    </h6>
                    <div class="bmi-range-container">
                        <?php foreach($bmi_ranges as $range): ?>
                        <div class="bmi-range-item">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="bmi-range-dot" style="background: <?= $range['color'] ?>;"></div>
                                    <span class="text-white fw-semibold">
                                        <span style="margin-right: 5px;"><?= $range['emoji'] ?></span>
                                        <?= $range['status'] ?>
                                    </span>
                                </div>
                                <span class="small" style="color: <?= $range['color'] ?>;"><?= $range['range'] ?></span>
                            </div>
                            <div class="progress mt-2" style="height: 6px; background: rgba(255,255,255,0.1); border-radius: 3px;">
                                <div class="progress-bar" style="width: <?= $range['status'] == 'Normal' ? '25%' : ($range['status'] == 'Underweight' ? '20%' : ($range['status'] == 'Overweight' ? '25%' : '30%')) ?>; background: <?= $range['color'] ?>; border-radius: 3px;"></div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                
                <div class="bmi-glass-card p-4 mb-4">
                    <h6 class="small fw-bold mb-3" style="color: #ff00ff;">
                        <i class="fa-solid fa-heartbeat me-2"></i>HEALTH TIPS 💡
                    </h6>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="bmi-tip-card">
                                <i class="fa-solid fa-apple-alt fa-2x mb-2" style="color: #00f0ff;"></i>
                                <h6 class="text-white mb-1">🍎 Balanced Diet</h6>
                                <small class="text-white-50">Eat variety of nutrients-rich foods</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="bmi-tip-card">
                                <i class="fa-solid fa-person-walking fa-2x mb-2" style="color: #ff00ff;"></i>
                                <h6 class="text-white mb-1">🏃 Regular Exercise</h6>
                                <small class="text-white-50">At least 30 min daily activity</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="bmi-tip-card">
                                <i class="fa-solid fa-bed fa-2x mb-2" style="color: #00f0ff;"></i>
                                <h6 class="text-white mb-1">😴 Quality Sleep</h6>
                                <small class="text-white-50">7-9 hours per night</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="bmi-tip-card">
                                <i class="fa-solid fa-droplet fa-2x mb-2" style="color: #ff00ff;"></i>
                                <h6 class="text-white mb-1">💧 Stay Hydrated</h6>
                                <small class="text-white-50">Drink 8+ glasses of water daily</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bmi-glass-card p-3">
                    <div class="d-flex align-items-center gap-3">
                        <i class="fa-solid fa-face-smile-wink fa-2x" style="color: #ffc107;"></i>
                        <div>
                            <small class="text-white-50 d-block">💡 Did You Know?</small>
                            <small class="text-white fst-italic">✨ The average BMI of Olympic athletes ranges from 22-24! ✨</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Real-time BMI calculation
        const weightInput = document.getElementById('weight');
        const heightInput = document.getElementById('height');
        
        function calculateLiveBMI() {
            const weight = parseFloat(weightInput?.value);
            const heightCm = parseFloat(heightInput?.value);
            
            if (weight && heightCm && heightCm > 0) {
                const heightM = heightCm / 100;
                const bmi = (weight / (heightM * heightM)).toFixed(1);
                console.log(%c📊 Live BMI Preview: ${bmi}, 'color: #00f0ff; font-size: 12px;');
            }
        }
        
        if (weightInput && heightInput) {
            weightInput.addEventListener('input', calculateLiveBMI);
            heightInput.addEventListener('input', calculateLiveBMI);
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>               tukar saya upload kat github
