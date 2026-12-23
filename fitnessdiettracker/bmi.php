
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BMI Calculator - FitTrack Elite</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            background: linear-gradient(135deg, #080817, #15152c, #09091b);
            color: white;
            font-family: Arial, sans-serif;
            min-height: 100vh;
        }

        .container-fluid {
            max-width: 1400px;
        }

        .bmi-glass-card {
            background: rgba(0, 0, 0, 0.45);
            backdrop-filter: blur(12px);
            border-radius: 24px;
            border: 1px solid rgba(0, 240, 255, 0.2);
            transition: 0.3s;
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
            margin: auto;
            border: 2px solid rgba(0,240,255,0.3);
        }

        .bmi-glass-input {
            background: rgba(255,255,255,0.08) !important;
            border: 1px solid rgba(0,240,255,0.3) !important;
            border-radius: 14px !important;
            color: white !important;
            padding: 12px 15px !important;
        }

        .bmi-glass-input:focus {
            background: rgba(255,255,255,0.12) !important;
            border-color: #ff00ff !important;
            box-shadow: 0 0 15px rgba(255,0,255,0.3);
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
            color: white;
            width: 100%;
            transition: 0.3s;
        }

        .bmi-btn-primary:hover {
            transform: scale(1.02);
            box-shadow: 0 5px 20px rgba(0,240,255,0.4);
            color: white;
        }

        .bmi-result-card {
            background: rgba(255,255,255,0.05);
            border-radius: 20px;
            padding: 20px;
            border: 2px solid;
            animation: fadeInUp 0.6s ease;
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
        }

        .bmi-tip-card {
            background: rgba(255,255,255,0.05);
            border-radius: 16px;
            padding: 20px 15px;
            text-align: center;
            transition: 0.3s;
            height: 100%;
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
            color: rgba(255,255,255,0.75) !important;
        }

        .form-label {
            color: white !important;
            font-weight: 500;
        }

        .bmi-heading {
            background: linear-gradient(135deg, #fff, #00f0ff);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .error-message {
            color: #ff7070;
            font-size: 14px;
            margin-top: 10px;
        }

        @media (max-width: 768px) {
            .container-fluid {
                padding-left: 15px !important;
                padding-right: 15px !important;
            }

            .bmi-number {
                font-size: 3rem;
            }
        }
    </style>
</head>

<body>

<div class="container-fluid px-5 mt-4">

    <!-- Page Heading -->
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="fw-bold display-6 mb-0">
                <i class="fa-solid fa-calculator text-cyan me-2"></i>
                BMI <span class="text-cyan">Calculator</span> 📊
            </h2>

            <p class="text-white-50 mt-2">
                <i class="fa-solid fa-heartbeat text-magenta me-2"></i>
                Know your body, track your progress! 💪
            </p>
        </div>
    </div>

    <div class="row g-4">

        <!-- BMI Calculator -->
        <div class="col-lg-6">

            <div class="bmi-glass-card p-4">

                <div class="text-center mb-4">

                    <div class="bmi-icon-wrapper mb-3">
                        <i class="fa-solid fa-scale-balanced fa-3x text-cyan"></i>
                    </div>

                    <h4 class="fw-bold bmi-heading">
                        Calculate Your BMI
                    </h4>

                    <p class="text-white-50 small">
                        Body Mass Index (BMI) is a measure based on height and weight 📏
                    </p>

                </div>

                <form id="bmiForm">

                    <div class="mb-4">
                        <label class="form-label mb-2">
                            <i class="fa-solid fa-weight-scale text-cyan me-2"></i>
                            Weight (kg) ⚖️
                        </label>

                        <input
                            type="number"
                            id="weight"
                            class="form-control bmi-glass-input"
                            placeholder="e.g., 70 kg"
                            step="0.1"
                            min="0.1"
                            required
                        >
                    </div>

                    <div class="mb-4">
                        <label class="form-label mb-2">
                            <i class="fa-solid fa-ruler-vertical text-magenta me-2"></i>
                            Height (cm) 📏
                        </label>

                        <input
                            type="number"
                            id="height"
                            class="form-control bmi-glass-input"
                            placeholder="e.g., 175 cm"
                            step="0.1"
                            min="1"
                            required
                        >
                    </div>

                    <button type="submit" class="btn bmi-btn-primary">
                        <i class="fa-solid fa-chart-line me-2"></i>
                        CALCULATE BMI 🎯
                    </button>

                    <p id="errorMessage" class="error-message"></p>

                </form>

                <!-- BMI Result -->
                <div id="resultCard" class="bmi-result-card mt-4" style="display:none;">

                    <div class="text-center">

                        <div class="mb-3">
                            <i id="resultIcon" class="fa-solid fa-3x"></i>
                        </div>

                        <h6 class="text-white-50 small mb-2">
                            🎯 YOUR BMI SCORE
                        </h6>

                        <div id="bmiNumber" class="bmi-number">
                            0.0
                        </div>

                        <div id="bmiStatus" class="bmi-status mt-2">
                            Normal Weight
                        </div>

                        <p id="suggestion" class="text-white-50 small mt-3 mb-0"></p>

                    </div>

                </div>

            </div>

        </div>

        <!-- Right Section -->
        <div class="col-lg-6">

            <!-- BMI Range Chart -->
            <div class="bmi-glass-card p-4 mb-4">

                <h6 class="small fw-bold mb-3 text-cyan">
                    <i class="fa-solid fa-chart-simple me-2"></i>
                    BMI RANGE CHART 📊
                </h6>

                <div class="bmi-range-container">

                    <div class="bmi-range-item">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center gap-2">
                                <div class="bmi-range-dot" style="background:#00f0ff;"></div>
                                <span class="text-white fw-semibold">⚠️ Underweight</span>
                            </div>
                            <span class="small" style="color:#00f0ff;">Below 18.5</span>
                        </div>
                        <div class="progress mt-2" style="height:6px;background:rgba(255,255,255,0.1);">
                            <div class="progress-bar" style="width:20%;background:#00f0ff;"></div>
                        </div>
                    </div>

                    <div class="bmi-range-item">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center gap-2">
                                <div class="bmi-range-dot" style="background:#28a745;"></div>
                                <span class="text-white fw-semibold">✅ Normal Weight</span>
                            </div>
                            <span class="small" style="color:#28a745;">18.5 - 24.9</span>
                        </div>
                        <div class="progress mt-2" style="height:6px;background:rgba(255,255,255,0.1);">
                            <div class="progress-bar" style="width:25%;background:#28a745;"></div>
                        </div>
                    </div>

                    <div class="bmi-range-item">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center gap-2">
                                <div class="bmi-range-dot" style="background:#ffc107;"></div>
                                <span class="text-white fw-semibold">📈 Overweight</span>
                            </div>
                            <span class="small" style="color:#ffc107;">25 - 29.9</span>
                        </div>
                        <div class="progress mt-2" style="height:6px;background:rgba(255,255,255,0.1);">
                            <div class="progress-bar" style="width:25%;background:#ffc107;"></div>
                        </div>
                    </div>

                    <div class="bmi-range-item">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center gap-2">
                                <div class="bmi-range-dot" style="background:#ff00ff;"></div>
                                <span class="text-white fw-semibold">🔴 Obese</span>
                            </div>
                            <span class="small" style="color:#ff00ff;">30 and above</span>
                        </div>
                        <div class="progress mt-2" style="height:6px;background:rgba(255,255,255,0.1);">
                            <div class="progress-bar" style="width:30%;background:#ff00ff;"></div>
                        </div>
                    </div>

                </div>

            </div>

            <!-- Health Tips -->
            <div class="bmi-glass-card p-4 mb-4">

                <h6 class="small fw-bold mb-3 text-magenta">
                    <i class="fa-solid fa-heartbeat me-2"></i>
                    HEALTH TIPS 💡
                </h6>

                <div class="row g-3">

                    <div class="col-md-6">
                        <div class="bmi-tip-card">
                            <i class="fa-solid fa-apple-alt fa-2x mb-2 text-cyan"></i>
                            <h6 class="text-white mb-1">🍎 Balanced Diet</h6>
                            <small class="text-white-50">
                                Eat a variety of nutrient-rich foods.
                            </small>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="bmi-tip-card">
                            <i class="fa-solid fa-person-walking fa-2x mb-2 text-magenta"></i>
                            <h6 class="text-white mb-1">🏃 Regular Exercise</h6>
                            <small class="text-white-50">
                                Stay active with regular physical activity.
                            </small>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="bmi-tip-card">
                            <i class="fa-solid fa-bed fa-2x mb-2 text-cyan"></i>
                            <h6 class="text-white mb-1">😴 Quality Sleep</h6>
                            <small class="text-white-50">
                                Aim for 7-9 hours of sleep per night.
                            </small>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="bmi-tip-card">
                            <i class="fa-solid fa-droplet fa-2x mb-2 text-magenta"></i>
                            <h6 class="text-white mb-1">💧 Stay Hydrated</h6>
                            <small class="text-white-50">
                                Drink enough water throughout the day.
                            </small>
                        </div>
                    </div>

                </div>

            </div>

            <!-- Did You Know -->
            <div class="bmi-glass-card p-3">

                <div class="d-flex align-items-center gap-3">

                    <i class="fa-solid fa-face-smile-wink fa-2x text-yellow"></i>

                    <div>
                        <small class="text-white-50 d-block">
                            💡 Did You Know?
                        </small>

                        <small class="text-white fst-italic">
                            ✨ BMI is a screening tool and does not directly measure body fat. ✨
                        </small>
                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<script>

document.getElementById("bmiForm").addEventListener("submit", function(event) {

    event.preventDefault();

    const weight = parseFloat(document.getElementById("weight").value);
    const heightCm = parseFloat(document.getElementById("height").value);

    const errorMessage = document.getElementById("errorMessage");
    const resultCard = document.getElementById("resultCard");

    errorMessage.textContent = "";

    // Validate input
    if (!Number.isFinite(weight) || !Number.isFinite(heightCm) ||
        weight <= 0 || heightCm <= 0) {

        errorMessage.textContent = "Please enter valid weight and height!";
        resultCard.style.display = "none";
        return;
    }

    // Convert height from cm to meters
    const heightM = heightCm / 100;

    // Calculate BMI
    const bmi = weight / (heightM * heightM);
    const bmiRounded = bmi.toFixed(1);

    let message = "";
    let color = "";
    let icon = "";
    let suggestion = "";

    // BMI categories
    if (bmi < 18.5) {

        message = "Underweight";
        color = "#00f0ff";
        icon = "fa-face-frown";
        suggestion = "🍎 Consider a balanced diet with nutrient-rich foods!";

    } else if (bmi < 25) {

        message = "Normal Weight";
        color = "#28a745";
        icon = "fa-face-smile";
        suggestion = "🌟 Great job! Maintain a balanced diet and regular exercise!";

    } else if (bmi < 30) {

        message = "Overweight";
        color = "#ffc107";
        icon = "fa-face-meh";
        suggestion = "🎯 Focus on healthy eating habits and regular physical activity!";

    } else {

        message = "Obese";
        color = "#ff00ff";
        icon = "fa-face-frown";
        suggestion = "💪 Consider discussing your health goals with a healthcare professional!";

    }

    // Display result
    resultCard.style.display = "block";

    document.getElementById("bmiNumber").textContent = bmiRounded;

    document.getElementById("bmiNumber").style.color = color;

    document.getElementById("bmiNumber").style.textShadow =
        "0 0 20px " + color;

    document.getElementById("bmiStatus").textContent = message;

    document.getElementById("bmiStatus").style.color = color;

    document.getElementById("bmiStatus").style.borderColor = color;

    document.getElementById("bmiStatus").style.backgroundColor =
        color + "22";

    document.getElementById("resultCard").style.borderColor = color;

    document.getElementById("resultIcon").className =
        "fa-solid " + icon + " fa-3x";

    document.getElementById("resultIcon").style.color = color;

    document.getElementById("suggestion").textContent = suggestion;

});

</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
