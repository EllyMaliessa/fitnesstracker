
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FitTrack Login - Neon Edition</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background:
                linear-gradient(rgba(0, 0, 0, 0.65), rgba(0, 0, 0, 0.8)),
                url('assets/bg-gym.jpg') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .glass-card {
            background: rgba(0, 0, 0, 0.55);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-radius: 30px;
            border: 1px solid rgba(255, 255, 255, 0.15);
            padding: 40px;
            width: 100%;
            max-width: 450px;
            box-shadow: 0 25px 45px rgba(0, 0, 0, 0.3);
        }

        .logo-icon {
            width: 60px;
            height: 60px;
            border: 4px solid #ff00ff;
            transform: rotate(45deg);
            border-radius: 12px;
            margin: 0 auto 20px;
            box-shadow: 0 0 20px #ff00ff;
        }

        h4 {
            color: white;
            letter-spacing: 4px;
            font-weight: 300;
            text-align: center;
        }

        h3 {
            color: white;
            text-align: center;
            margin-bottom: 25px;
        }

        .alert {
            background: rgba(255, 68, 68, 0.2);
            border: 1px solid #ff4444;
            color: #ff8888;
            border-radius: 12px;
            padding: 10px;
            font-size: 14px;
            margin-bottom: 20px;
            display: none;
        }

        .form-label {
            color: rgba(255, 255, 255, 0.8);
            font-size: 12px;
            margin-bottom: 5px;
            font-weight: 500;
        }

        .glass-input {
            background: rgba(255, 255, 255, 0.1) !important;
            border: 1px solid rgba(255, 255, 255, 0.25) !important;
            border-radius: 12px !important;
            color: white !important;
            padding: 12px !important;
            width: 100%;
        }

        .glass-input:focus {
            background: rgba(255, 255, 255, 0.18) !important;
            border-color: #ff00ff !important;
            outline: none;
            box-shadow: 0 0 15px rgba(255, 0, 255, 0.3);
        }

        .glass-input::placeholder {
            color: rgba(255, 255, 255, 0.5);
        }

        .btn-login {
            background: linear-gradient(45deg, #ff00ff, #8b00ff);
            border: none;
            padding: 12px;
            border-radius: 12px;
            color: white;
            font-weight: bold;
            width: 100%;
            transition: 0.3s;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 0 25px rgba(255, 0, 255, 0.5);
        }

        .text-white-50 {
            color: rgba(255, 255, 255, 0.6) !important;
        }

        .neon-text {
            text-shadow: 0 0 10px #ff00ff;
        }

        a {
            text-decoration: none;
        }

        a:hover {
            color: #ff00ff !important;
        }

        @media (max-width: 480px) {
            .glass-card {
                padding: 30px 22px;
                margin: 15px;
            }
        }
    </style>
</head>

<body>

<div class="container d-flex justify-content-center align-items-center min-vh-100">

    <div class="glass-card p-5 shadow-lg text-center">

        <div class="mb-3 d-flex justify-content-center">
            <div class="logo-icon"></div>
        </div>

        <h4 class="text-white fw-light mb-4">FITTRACK</h4>

        <h3 class="text-white mb-4 fw-normal">Welcome back</h3>

        <!-- Error Message -->
        <div class="alert py-2 small" id="errorMessage">
            Username or password wrong!
        </div>

        <!-- Login Form -->
        <form id="loginForm" class="text-start">

            <div class="mb-3">
                <label class="form-label small">
                    📧 Email / Username
                </label>

                <input
                    type="text"
                    id="username"
                    class="form-control glass-input"
                    placeholder="testuser"
                    required
                >
            </div>

            <div class="mb-2">
                <label class="form-label small">
                    🔒 Password
                </label>

                <input
                    type="password"
                    id="password"
                    class="form-control glass-input"
                    placeholder="12345"
                    required
                >
            </div>

            <div class="text-start mb-4">
                <a href="#" id="forgotPassword"
                   class="text-white-50 text-decoration-none small">
                    Forget Password?
                </a>
            </div>

            <button type="submit" class="btn btn-login w-100 fw-bold">
                <i class="fa-solid fa-arrow-right-to-bracket me-2"></i>
                LOGIN
            </button>

        </form>

        <div class="mt-5 small">
            <span class="text-white-50">New Member?</span>

            <a href="#" id="signUp"
               class="text-white text-decoration-none fw-bold neon-text">
                Sign UP
            </a>
        </div>

        <div class="mt-3">
            <small class="text-white-50">
                <i class="fa-solid fa-flask me-1"></i>
                Demo: testuser / 12345
            </small>
        </div>

    </div>

</div>


<script>
    // Login validation
    document.getElementById("loginForm").addEventListener("submit", function(event) {

        event.preventDefault();

        const username = document.getElementById("username").value.trim();
        const password = document.getElementById("password").value;

        const errorMessage = document.getElementById("errorMessage");

        // Demo login details
        if (username === "testuser" && password === "12345") {

            // Save login status
            localStorage.setItem("fittrack_user", username);
            localStorage.setItem("fittrack_logged_in", "true");

            // Redirect to dashboard
            window.location.href = "dashboard.html";

        } else {

            // Display error message
            errorMessage.style.display = "block";
            errorMessage.textContent = "Username or password wrong!";

        }

    });


    // Hide error message when user starts typing
    document.getElementById("username").addEventListener("input", hideError);
    document.getElementById("password").addEventListener("input", hideError);

    function hideError() {
        document.getElementById("errorMessage").style.display = "none";
    }


    // Forget password message
    document.getElementById("forgotPassword").addEventListener("click", function(event) {
        event.preventDefault();
        alert("Please contact the administrator to reset your password.");
    });


    // Sign up message
    document.getElementById("signUp").addEventListener("click", function(event) {
        event.preventDefault();
        alert("Registration is not available in this demo version.");
    });

</script>

</body>
</html>
