<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

// Make the upload folder if it does not exist
$upload_dir = 'uploads/profile/';
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

// profile picture upload
$profile_pic = isset($_SESSION['profile_pic']) ? $_SESSION['profile_pic'] : '';
$upload_message = "";
$upload_error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Handle profile picture upload
    if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $filename = $_FILES['profile_pic']['name'];
        $filetype = pathinfo($filename, PATHINFO_EXTENSION);
        $filesize = $_FILES['profile_pic']['size'];
        
        if (!in_array(strtolower($filetype), $allowed)) {
            $upload_error = "Only JPG, PNG, GIF, and WEBP files are allowed!";
        }
        elseif ($filesize > 2 * 1024 * 1024) {
            $upload_error = "File size must be less than 2MB!";
        }
        else {
            $new_filename = $_SESSION['user'] . '_' . time() . '.' . $filetype;
            $destination = $upload_dir . $new_filename;
            
            if (move_uploaded_file($_FILES['profile_pic']['tmp_name'], $destination)) {
                if (!empty($profile_pic) && file_exists($upload_dir . $profile_pic)) {
                    unlink($upload_dir . $profile_pic);
                }
                
                $_SESSION['profile_pic'] = $new_filename;
                $profile_pic = $new_filename;
                $upload_message = "Profile picture updated successfully! 🎉";
            } else {
                $upload_error = "Failed to upload image. Please try again!";
            }
        }
    }
    
    if (isset($_POST['remove_pic'])) {
        if (!empty($profile_pic) && file_exists($upload_dir . $profile_pic)) {
            unlink($upload_dir . $profile_pic);
        }
        $_SESSION['profile_pic'] = '';
        $profile_pic = '';
        $upload_message = "Profile picture removed!";
    }
    
    if (isset($_POST['save_settings'])) {
        $step_goal = $_POST['step_goal'] ?? 10000;
        $theme_color = $_POST['theme_color'] ?? 'magenta';
        $weight_goal = $_POST['weight_goal'] ?? 70;
        $workout_reminder = $_POST['workout_reminder'] ?? '18:00';
        
        $_SESSION['step_goal'] = $step_goal;
        $_SESSION['theme_color'] = $theme_color;
        $_SESSION['weight_goal'] = $weight_goal;
        $_SESSION['workout_reminder'] = $workout_reminder;
        
        $upload_message = "Settings saved successfully! 🎉";
    }
    
    if (isset($_POST['change_password'])) {
        $old_password = $_POST['old_password'] ?? '';
        $new_password = $_POST['new_password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';
        
        if (empty($old_password) || empty($new_password) || empty($confirm_password)) {
            $upload_error = "Please fill all password fields!";
        } elseif ($new_password !== $confirm_password) {
            $upload_error = "New passwords do not match!";
        } elseif (strlen($new_password) < 6) {
            $upload_error = "Password must be at least 6 characters!";
        } else {
            $upload_message = "Password changed successfully! 🔒";
        }
    }
}

if (!isset($_SESSION['step_goal'])) $_SESSION['step_goal'] = 10000;
if (!isset($_SESSION['theme_color'])) $_SESSION['theme_color'] = 'magenta';
if (!isset($_SESSION['weight_goal'])) $_SESSION['weight_goal'] = 70;
if (!isset($_SESSION['workout_reminder'])) $_SESSION['workout_reminder'] = '18:00';

$step_goal_formatted = number_format($_SESSION['step_goal']);
$member_since = date('F Y', strtotime('-3 months'));

$profile_pic_url = !empty($profile_pic) ? 'uploads/profile/' . $profile_pic : 'https://ui-avatars.com/api/?name=' . urlencode($_SESSION['user']) . '&background=ff00ff&color=fff&size=128&bold=true';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - FitTrack Elite</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Profile Page Styles */
        body { background: linear-gradient(135deg, #0f0c29, #302b63, #24243e); min-height: 100vh; font-family: 'Poppins', sans-serif; }
        
        .profile-glass-card {
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(12px);
            border-radius: 24px;
            border: 1px solid rgba(0, 240, 255, 0.2);
            transition: all 0.3s;
            padding: 25px;
            margin-bottom: 25px;
        }
        .profile-glass-card:hover {
            transform: translateY(-3px);
            border-color: rgba(255, 0, 255, 0.4);
        }
        
        .profile-avatar-img {
            width: 128px;
            height: 128px;
            border-radius: 50%;
            border: 4px solid #ff00ff;
            box-shadow: 0 0 30px rgba(255,0,255,0.3);
            transition: all 0.3s;
        }
        .profile-avatar-img:hover {
            transform: scale(1.05);
        }
        
        .profile-avatar-container {
            position: relative;
            display: inline-block;
        }
        
        .profile-edit-overlay {
            position: absolute;
            bottom: 5px;
            right: 5px;
            background: #ff00ff;
            border-radius: 50%;
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            border: 2px solid #1a1a2e;
            transition: all 0.3s;
        }
        .profile-edit-overlay:hover {
            transform: scale(1.1);
            background: #00f0ff;
        }
        
        .profile-stat-mini {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 16px;
            padding: 12px;
            text-align: center;
            transition: all 0.3s;
        }
        .profile-stat-mini:hover {
            background: rgba(255, 0, 255, 0.1);
            transform: translateY(-3px);
        }
        
        .profile-badge {
            display: inline-block;
            padding: 5px 15px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 20px;
            font-size: 0.8rem;
            color: rgba(255, 255, 255, 0.6);
        }
        
        .profile-tabs {
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            gap: 10px;
        }
        .profile-tabs .nav-link {
            background: transparent;
            border: none;
            color: rgba(255, 255, 255, 0.5);
            padding: 10px 20px;
            border-radius: 12px;
            transition: all 0.3s;
            font-weight: 500;
        }
        .profile-tabs .nav-link:hover {
            color: #00f0ff;
            background: rgba(0, 240, 255, 0.1);
        }
        .profile-tabs .nav-link.active {
            background: linear-gradient(135deg, rgba(255, 0, 255, 0.2), rgba(0, 240, 255, 0.1));
            color: #ff00ff;
            border-bottom: 2px solid #ff00ff;
        }
        
        .profile-glass-input {
            background: rgba(255, 255, 255, 0.08) !important;
            border: 1px solid rgba(0, 240, 255, 0.3) !important;
            border-radius: 14px !important;
            color: white !important;
            padding: 12px 15px !important;
        }
        .profile-glass-input:focus {
            background: rgba(255, 255, 255, 0.12) !important;
            border-color: #ff00ff !important;
            outline: none;
        }
        
        .profile-color-dot {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            cursor: pointer;
            border: 2px solid transparent;
            transition: all 0.3s;
        }
        .profile-color-dot:hover {
            transform: scale(1.1);
        }
        .profile-color-dot.active {
            border-color: white;
            box-shadow: 0 0 15px currentColor;
        }
        
        .profile-btn-primary {
            background: linear-gradient(135deg, #ff00ff, #8b00ff);
            border: none;
            padding: 12px;
            border-radius: 14px;
            font-weight: bold;
            color: white;
            width: 100%;
            transition: all 0.3s;
        }
        .profile-btn-primary:hover {
            transform: scale(1.02);
            box-shadow: 0 5px 20px rgba(255, 0, 255, 0.4);
        }
        
        .profile-btn-secondary {
            background: linear-gradient(135deg, #00f0ff, #0072ff);
            border: none;
            padding: 12px;
            border-radius: 14px;
            font-weight: bold;
            color: white;
            width: 100%;
            transition: all 0.3s;
        }
        .profile-btn-secondary:hover {
            transform: scale(1.02);
            box-shadow: 0 5px 20px rgba(0, 240, 255, 0.4);
        }
        
        .profile-notification-item {
            background: rgba(255, 255, 255, 0.03);
            border-radius: 16px;
            padding: 15px;
            margin-bottom: 12px;
            transition: all 0.3s;
        }
        .profile-notification-item:hover {
            background: rgba(0, 240, 255, 0.08);
            transform: translateX(5px);
        }
        
        .profile-security-info {
            background: rgba(255, 255, 255, 0.03);
            border-left: 3px solid #00f0ff;
        }
        
        .form-check-input:checked {
            background-color: #ff00ff;
            border-color: #ff00ff;
        }
        
        .text-cyan { color: #00f0ff !important; }
        .text-magenta { color: #ff00ff !important; }
        .text-green { color: #00ff88 !important; }
        .text-white-50 { color: rgba(255, 255, 255, 0.5) !important; }
        
        .upload-options {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: rgba(0,0,0,0.95);
            border-radius: 15px;
            padding: 15px;
            display: none;
            flex-direction: column;
            gap: 10px;
            min-width: 200px;
            z-index: 10;
        }
        .upload-options.active {
            display: flex;
        }
        .upload-option-btn {
            background: linear-gradient(135deg, #ff00ff, #8b00ff);
            border: none;
            padding: 10px;
            border-radius: 10px;
            color: white;
            font-weight: bold;
            transition: all 0.3s;
        }
        .upload-option-btn:hover {
            transform: scale(1.02);
            box-shadow: 0 0 15px rgba(255,0,255,0.5);
        }
        
        .profile-camera-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.95);
            z-index: 10000;
            justify-content: center;
            align-items: center;
        }
        .profile-camera-modal.active {
            display: flex;
        }
        .profile-camera-container {
            background: #1a1a2e;
            border-radius: 20px;
            padding: 20px;
            max-width: 500px;
            width: 90%;
        }
        #camera-preview {
            width: 100%;
            max-width: 400px;
            border-radius: 15px;
            margin: 0 auto;
            display: block;
        }
        .btn-neon-magenta {
            background: linear-gradient(135deg, #ff00ff, #8b00ff);
            border: none;
            padding: 10px 20px;
            border-radius: 12px;
            color: white;
            font-weight: bold;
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
                            <i class="fa-solid fa-user-astronaut text-magenta me-3"></i>
                            My <span class="text-magenta">Profile</span>
                        </h2>
                        <p class="text-white-50 mt-2">
                            <i class="fa-solid fa-cog text-cyan me-2"></i>
                            Manage your account and preferences, <?= ucfirst($_SESSION['user']) ?>!
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <?php if ($upload_message): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert" style="background: rgba(0,255,136,0.2); border: 1px solid #00ff88; color: #00ff88;">
                <i class="fa-solid fa-circle-check me-2"></i><?= $upload_message ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if ($upload_error): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert" style="background: rgba(255,0,0,0.2); border: 1px solid #ff4444; color: #ff8888;">
                <i class="fa-solid fa-circle-exclamation me-2"></i><?= $upload_error ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="row g-4">
            <!-- Left Column - Profile Card -->
            <div class="col-lg-4">
                <div class="profile-glass-card p-4 text-center">
                    <div class="profile-avatar-wrapper mb-4">
                        <div class="profile-avatar-container" id="avatarContainer">
                            <img src="<?= $profile_pic_url ?>" class="profile-avatar-img" id="profileImage" alt="Avatar">
                            <div class="profile-edit-overlay" onclick="toggleUploadOptions()">
                                <i class="fa-solid fa-camera"></i>
                            </div>
                            <div class="upload-options" id="uploadOptions">
                                <button class="upload-option-btn" onclick="triggerFileUpload()">
                                    <i class="fa-solid fa-image me-2"></i>Upload from Device
                                </button>
                                <button class="upload-option-btn" onclick="openCamera()">
                                    <i class="fa-solid fa-camera me-2"></i>Take Photo
                                </button>
                                <?php if (!empty($profile_pic) && strpos($profile_pic_url, 'ui-avatars.com') === false): ?>
                                <button class="upload-option-btn" style="background: linear-gradient(135deg, #dc3545, #c82333);" onclick="removeProfilePic()">
                                    <i class="fa-solid fa-trash me-2"></i>Remove Photo
                                </button>
                                <?php endif; ?>
                                <button class="upload-option-btn" style="background: linear-gradient(135deg, #666, #444);" onclick="toggleUploadOptions()">
                                    <i class="fa-solid fa-times me-2"></i>Cancel
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <h3 class="text-white fw-bold mb-1"><?= ucfirst($_SESSION['user']) ?></h3>
                    <p class="text-white-50 mb-2">
                        <i class="fa-regular fa-gem me-1"></i>Premium Member
                    </p>
                    <div class="profile-badge mb-3">
                        <i class="fa-regular fa-calendar-alt me-1"></i>Member since <?= $member_since ?>
                    </div>
                    
                    <div class="row g-2 mt-3">
                        <div class="col-4">
                            <div class="profile-stat-mini">
                                <i class="fa-solid fa-fire fa-lg text-magenta mb-1"></i>
                                <h5 class="text-white mb-0">1,240</h5>
                                <small class="text-white-50">Calories</small>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="profile-stat-mini">
                                <i class="fa-solid fa-shoe-prints fa-lg text-cyan mb-1"></i>
                                <h5 class="text-white mb-0">8.5k</h5>
                                <small class="text-white-50">Steps</small>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="profile-stat-mini">
                                <i class="fa-solid fa-clock fa-lg text-green mb-1"></i>
                                <h5 class="text-white mb-0">45</h5>
                                <small class="text-white-50">Mins</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column - Settings -->
            <div class="col-lg-8">
                <div class="profile-glass-card p-4">
                    <ul class="nav nav-tabs profile-tabs mb-4" id="profileTab" role="tablist">
                        <li class="nav-item">
                            <button class="nav-link active" id="general-tab" data-bs-toggle="tab" data-bs-target="#general" type="button" role="tab">
                                <i class="fa-solid fa-user-gear me-2"></i>General
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" id="security-tab" data-bs-toggle="tab" data-bs-target="#security" type="button" role="tab">
                                <i class="fa-solid fa-lock me-2"></i>Security
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" id="notifications-tab" data-bs-toggle="tab" data-bs-target="#notifications" type="button" role="tab">
                                <i class="fa-solid fa-bell me-2"></i>Notifications
                            </button>
                        </li>
                    </ul>
                    
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="general" role="tabpanel">
                            <form method="POST" enctype="multipart/form-data">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label text-white-50 small">
                                            <i class="fa-solid fa-walking me-1"></i>Daily Step Goal
                                        </label>
                                        <select name="step_goal" class="form-select profile-glass-input">
                                            <option value="5000" <?= $_SESSION['step_goal'] == 5000 ? 'selected' : '' ?>>5,000 Steps</option>
                                            <option value="7500" <?= $_SESSION['step_goal'] == 7500 ? 'selected' : '' ?>>7,500 Steps</option>
                                            <option value="10000" <?= $_SESSION['step_goal'] == 10000 ? 'selected' : '' ?>>10,000 Steps</option>
                                            <option value="15000" <?= $_SESSION['step_goal'] == 15000 ? 'selected' : '' ?>>15,000 Steps</option>
                                            <option value="20000" <?= $_SESSION['step_goal'] == 20000 ? 'selected' : '' ?>>20,000 Steps</option>
                                        </select>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label class="form-label text-white-50 small">
                                            <i class="fa-solid fa-weight-scale me-1"></i>Weight Goal (kg)
                                        </label>
                                        <input type="number" name="weight_goal" class="form-control profile-glass-input" value="<?= $_SESSION['weight_goal'] ?>" step="0.5">
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label class="form-label text-white-50 small">
                                            <i class="fa-solid fa-palette me-1"></i>Theme Color
                                        </label>
                                        <div class="d-flex gap-3 mt-2">
                                            <div class="profile-color-dot <?= $_SESSION['theme_color'] == 'magenta' ? 'active' : '' ?>" style="background: #ff00ff;" onclick="selectColor('magenta')"></div>
                                            <div class="profile-color-dot <?= $_SESSION['theme_color'] == 'cyan' ? 'active' : '' ?>" style="background: #00f0ff;" onclick="selectColor('cyan')"></div>
                                            <div class="profile-color-dot <?= $_SESSION['theme_color'] == 'purple' ? 'active' : '' ?>" style="background: #8a2be2;" onclick="selectColor('purple')"></div>
                                            <div class="profile-color-dot <?= $_SESSION['theme_color'] == 'green' ? 'active' : '' ?>" style="background: #00ff88;" onclick="selectColor('green')"></div>
                                            <div class="profile-color-dot <?= $_SESSION['theme_color'] == 'orange' ? 'active' : '' ?>" style="background: #ff6b35;" onclick="selectColor('orange')"></div>
                                        </div>
                                        <input type="hidden" name="theme_color" id="theme_color" value="<?= $_SESSION['theme_color'] ?>">
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label class="form-label text-white-50 small">
                                            <i class="fa-solid fa-bell me-1"></i>Workout Reminder
                                        </label>
                                        <input type="time" name="workout_reminder" class="form-control profile-glass-input" value="<?= $_SESSION['workout_reminder'] ?>">
                                    </div>
                                    
                                    <div class="col-12 mt-3">
                                        <button type="submit" name="save_settings" class="btn profile-btn-primary w-100">
                                            <i class="fa-solid fa-floppy-disk me-2"></i>Save Settings
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        
                        <div class="tab-pane fade" id="security" role="tabpanel">
                            <form method="POST">
                                <div class="mb-3">
                                    <label class="form-label text-white-50 small">
                                        <i class="fa-solid fa-key me-1"></i>Current Password
                                    </label>
                                    <input type="password" name="old_password" class="form-control profile-glass-input" placeholder="Enter current password">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label text-white-50 small">
                                        <i class="fa-solid fa-lock me-1"></i>New Password
                                    </label>
                                    <input type="password" name="new_password" class="form-control profile-glass-input" placeholder="Enter new password">
                                </div>
                                <div class="mb-4">
                                    <label class="form-label text-white-50 small">
                                        <i class="fa-solid fa-check-circle me-1"></i>Confirm New Password
                                    </label>
                                    <input type="password" name="confirm_password" class="form-control profile-glass-input" placeholder="Confirm new password">
                                </div>
                                <button type="submit" name="change_password" class="btn profile-btn-secondary w-100">
                                    <i class="fa-solid fa-arrow-rotate-right me-2"></i>Change Password
                                </button>
                            </form>
                            
                            <div class="profile-security-info mt-4 p-3 rounded">
                                <div class="d-flex align-items-center gap-3">
                                    <i class="fa-solid fa-shield-haltered fa-2x text-cyan"></i>
                                    <div>
                                        <small class="text-white-50 d-block">Password Requirements:</small>
                                        <small class="text-white-50">Minimum 6 characters • Use mix of letters & numbers</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="tab-pane fade" id="notifications" role="tabpanel">
                            <div class="profile-notification-item">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <i class="fa-regular fa-bell me-2 text-cyan"></i>
                                        <span class="text-white">Daily Workout Reminder</span>
                                    </div>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" role="switch" id="workoutReminder" checked>
                                    </div>
                                </div>
                                <small class="text-white-50">Get notified about your daily workout schedule</small>
                            </div>
                            
                            <div class="profile-notification-item">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <i class="fa-regular fa-bell me-2 text-magenta"></i>
                                        <span class="text-white">Meal Time Reminder</span>
                                    </div>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" role="switch" id="mealReminder" checked>
                                    </div>
                                </div>
                                <small class="text-white-50">Get notified about your meal schedule</small>
                            </div>
                            
                            <div class="profile-notification-item">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <i class="fa-regular fa-bell me-2 text-green"></i>
                                        <span class="text-white">Weekly Progress Report</span>
                                    </div>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" role="switch" id="progressReport">
                                    </div>
                                </div>
                                <small class="text-white-50">Receive weekly summary of your fitness progress</small>
                            </div>
                            
                            <div class="profile-notification-item mb-0">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <i class="fa-regular fa-bell me-2 text-warning"></i>
                                        <span class="text-white">Achievement Alerts</span>
                                    </div>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" role="switch" id="achievementAlerts" checked>
                                    </div>
                                </div>
                                <small class="text-white-50">Get notified when you unlock new achievements</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <form id="uploadForm" method="POST" enctype="multipart/form-data" style="display: none;">
        <input type="file" name="profile_pic" id="fileInput" accept="image/*" onchange="this.form.submit()">
    </form>

    <div id="cameraModal" class="profile-camera-modal">
        <div class="profile-camera-container text-center">
            <h4 class="text-white mb-3">
                <i class="fa-solid fa-camera me-2"></i>Take a Photo
            </h4>
            <video id="camera-preview" autoplay playsinline></video>
            <canvas id="camera-canvas" style="display: none;"></canvas>
            <div class="d-flex gap-3 mt-3 justify-content-center">
                <button class="btn btn-neon-magenta" onclick="capturePhoto()">
                    <i class="fa-solid fa-camera me-2"></i>Capture
                </button>
                <button class="btn btn-secondary" onclick="closeCamera()">
                    <i class="fa-solid fa-times me-2"></i>Close
                </button>
            </div>
        </div>
    </div>

    <script>
        function toggleUploadOptions() {
            document.getElementById('uploadOptions').classList.toggle('active');
        }
        
        document.addEventListener('click', function(event) {
            const container = document.getElementById('avatarContainer');
            const menu = document.getElementById('uploadOptions');
            if (!container.contains(event.target) && menu.classList.contains('active')) {
                menu.classList.remove('active');
            }
        });
        
        function triggerFileUpload() {
            document.getElementById('fileInput').click();
            toggleUploadOptions();
        }
        
        function removeProfilePic() {
            if (confirm('Are you sure you want to remove your profile picture?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'remove_pic';
                input.value = '1';
                form.appendChild(input);
                document.body.appendChild(form);
                form.submit();
            }
            toggleUploadOptions();
        }
        
        let videoStream = null;
        
        function openCamera() {
            const modal = document.getElementById('cameraModal');
            modal.classList.add('active');
            toggleUploadOptions();
            
            if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
                navigator.mediaDevices.getUserMedia({ video: true })
                    .then(function(stream) {
                        videoStream = stream;
                        const video = document.getElementById('camera-preview');
                        video.srcObject = stream;
                        video.play();
                    })
                    .catch(function(error) {
                        alert('Unable to access camera.');
                        closeCamera();
                    });
            } else {
                alert('Camera not supported.');
                closeCamera();
            }
        }
        
        function capturePhoto() {
            const video = document.getElementById('camera-preview');
            const canvas = document.getElementById('camera-canvas');
            const context = canvas.getContext('2d');
            
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            context.drawImage(video, 0, 0, canvas.width, canvas.height);
            
            canvas.toBlob(function(blob) {
                const formData = new FormData();
                formData.append('profile_pic', blob, 'camera_capture.jpg');
                
                fetch(window.location.href, {
                    method: 'POST',
                    body: formData
                }).then(() => {
                    location.reload();
                });
            }, 'image/jpeg');
        }
        
        function closeCamera() {
            const modal = document.getElementById('cameraModal');
            modal.classList.remove('active');
            
            if (videoStream) {
                videoStream.getTracks().forEach(track => track.stop());
                videoStream = null;
            }
        }
        
        function selectColor(color) {
            document.getElementById('theme_color').value = color;
            
            document.querySelectorAll('.profile-color-dot').forEach(dot => {
                dot.classList.remove('active');
                if ((color === 'magenta' && dot.style.background === 'rgb(255, 0, 255)') ||
                    (color === 'cyan' && dot.style.background === 'rgb(0, 240, 255)') ||
                    (color === 'purple' && dot.style.background === 'rgb(138, 43, 226)') ||
                    (color === 'green' && dot.style.background === 'rgb(0, 255, 136)') ||
                    (color === 'orange' && dot.style.background === 'rgb(255, 107, 53)')) {
                    dot.classList.add('active');
                }
            });
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>