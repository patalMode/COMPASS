<?php
session_start();
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "useraccountsdb";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$errorMsg = "";
$successMsg = "";
$verificationCode = "";

// Function to generate a 4-digit code
function generateVerificationCode() {
    return rand(1000, 9999);
}

// Step 1: Email Submission
if (isset($_POST['submit_email'])) {
    $email = $conn->real_escape_string($_POST['email']);
    
    // Check if email exists in the database
    $stmt = $conn->prepare("SELECT * FROM accounts WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        // Email exists, generate code and store in session
        $verificationCode = generateVerificationCode();
        $_SESSION['reset_email'] = $email;
        $_SESSION['verification_code'] = $verificationCode;
        $_SESSION['code_generated_time'] = time();
        
        // Show the verification code on screen
        $successMsg = "Your verification code is: <strong>$verificationCode</strong>";
        header("Location: ForgotPass.php?step=2&show_code=$verificationCode");
        exit();
    } else {
        $errorMsg = "Email not found in our records.";
    }
    
    $stmt->close();
}

// Step 2: New Password Submission
if (isset($_POST['reset_password'])) {
    $enteredCode = $_POST['code'];
    $newPassword = $_POST['new_password'];
    $confirmPassword = $_POST['confirm_password'];
    
    // Check if session data exists
    if (!isset($_SESSION['verification_code']) || !isset($_SESSION['reset_email'])) {
        $errorMsg = "Session expired. Please start over.";
    } else {
        // Check if code has expired (10 minutes)
        $codeAge = time() - $_SESSION['code_generated_time'];
        if ($codeAge > 600) { // 10 minutes = 600 seconds
            $errorMsg = "Verification code has expired. Please start over.";
            unset($_SESSION['verification_code']);
            unset($_SESSION['reset_email']);
            unset($_SESSION['code_generated_time']);
        } else if ($enteredCode != $_SESSION['verification_code']) {
            $errorMsg = "Invalid verification code. Please try again.";
        } else if ($newPassword !== $confirmPassword) {
            $errorMsg = "Passwords do not match.";
        } else {
            // Validate password strength
            $uppercase = preg_match('@[A-Z]@', $newPassword);
            $lowercase = preg_match('@[a-z]@', $newPassword);
            $number = preg_match('@[0-9]@', $newPassword);
            $specialChars = preg_match('@[^\w]@', $newPassword);

            if (!$uppercase || !$lowercase || !$number || !$specialChars || strlen($newPassword) < 8) {
                $errorMsg = "Password must be at least 8 characters long and include an uppercase letter, lowercase letter, number, and special character.";
            } else {
                // Password is strong enough, update it
                $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
                $email = $_SESSION['reset_email'];
                
                $updateStmt = $conn->prepare("UPDATE accounts SET password = ? WHERE email = ?");
                $updateStmt->bind_param("ss", $hashedPassword, $email);
                
                if ($updateStmt->execute()) {
                    $successMsg = "Password reset successful!";
                    // Clear session variables
                    unset($_SESSION['verification_code']);
                    unset($_SESSION['reset_email']);
                    unset($_SESSION['code_generated_time']);
                    
                    // Redirect to login page after 3 seconds
                    header("refresh:3;url=LoginUI.php");
                } else {
                    $errorMsg = "Failed to update password. Please try again.";
                }
                
                $updateStmt->close();
            }
        }
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Compass - Forgot Password</title>
    <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="LoginUI.css">
    <!-- site icon -->
    <link rel="icon" href="assets/compass.jpg" type="image/jpeg">
    <!-- google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Additional styles for forgot password page */
        .back-link {
            margin-top: 20px;
            text-align: center;
        }
        .back-link a {
            color: #993300;
            text-decoration: none;
        }
        .success-message {
            background-color: rgba(0, 128, 0, 0.1);
            border-left: 4px solid #008000;
            color: #008000;
            padding: 10px;
            margin-bottom: 20px;
            display: none;
        }
        .step-indicator {
            display: flex;
            justify-content: center;
            margin-bottom: 20px;
        }
        .step {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background-color: #e0e0e0;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 10px;
            font-weight: bold;
        }
        .step.active {
            background-color: #993300;
            color: white;
        }
        .step-line {
            height: 2px;
            width: 50px;
            background-color: #e0e0e0;
            margin-top: 15px;
        }
        .step-line.active {
            background-color: #993300;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="content-section">
            <div class="header-section">
                <h2 style="margin: 0; padding: 0; font-size: 40px">COMPASS</h2>
            </div>
            
            <div class="login-form-container">
                <h1>Reset Your Password</h1>
                
                <?php if($errorMsg): ?>
                <div class="error-message" style="display: block;">
                    <?php echo $errorMsg; ?>
                </div>
                <?php endif; ?>
                
                <?php if($successMsg): ?>
                <div class="success-message" style="display: block;">
                    <?php echo $successMsg; ?>
                </div>
                <?php endif; ?>
                  <!-- Step Indicator -->
                <div class="step-indicator">
                    <div class="step <?php echo (!isset($_GET['step']) || $_GET['step'] == '1') ? 'active' : ''; ?>">1</div>
                    <div class="step-line <?php echo (isset($_GET['step']) && $_GET['step'] == '2') ? 'active' : ''; ?>"></div>
                    <div class="step <?php echo (isset($_GET['step']) && $_GET['step'] == '2') ? 'active' : ''; ?>">2</div>
                </div>
                
                <?php 
                // Determine which form to show based on step
                $step = isset($_GET['step']) ? $_GET['step'] : '1';
                
                if($step == '1'): ?>
                <!-- Step 1: Email Form -->
                <form action="ForgotPass.php" method="post">
                    <div class="form-group">
                        <label for="email">Enter your email address</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    <p>We'll generate a verification code for you to proceed with password reset.</p>
                    <button type="submit" name="submit_email" class="submit-btn">Generate Verification Code</button>
                </form>
                
                <?php elseif($step == '2'): ?>
                <!-- Step 2: Show Code and Password Reset Form -->
                <?php if(isset($_GET['show_code'])): ?>
                <div class="verification-code-display" style="background-color: #f0f8ff; border: 2px solid #993300; padding: 20px; margin-bottom: 20px; text-align: center; border-radius: 5px;">
                    <h3 style="color: #993300; margin: 0 0 10px 0;">Your Verification Code</h3>
                    <div style="font-size: 32px; font-weight: bold; color: #993300; letter-spacing: 8px; font-family: monospace;">
                        <?php echo htmlspecialchars($_GET['show_code']); ?>
                    </div>
                    <p style="color: #666; margin-top: 10px; font-size: 14px;">This code will expire in 10 minutes</p>
                </div>
                <?php endif; ?>
                
                <form action="ForgotPass.php?step=2" method="post">
                    <div class="form-group">
                        <label for="code">Enter the 4-digit verification code shown above</label>
                        <input type="text" id="code" name="code" required pattern="[0-9]{4}" maxlength="4" style="text-align: center; font-size: 18px; letter-spacing: 4px;">
                    </div>
                    
                    <div class="form-group">
                        <label for="new_password">New Password</label>
                        <div style="position: relative;">
                            <input type="password" id="new_password" name="new_password" required>
                            <span style="position: absolute; right: 10px; top: 12px; cursor: pointer;" 
                                onclick="togglePasswordVisibility('new_password')">👁️</span>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="confirm_password">Confirm Password</label>
                        <div style="position: relative;">
                            <input type="password" id="confirm_password" name="confirm_password" required>
                            <span style="position: absolute; right: 10px; top: 12px; cursor: pointer;" 
                                onclick="togglePasswordVisibility('confirm_password')">👁️</span>
                        </div>
                    </div>
                    
                    <p>Password must include at least 8 characters with uppercase, lowercase, number, and special character.</p>
                    <button type="submit" name="reset_password" class="submit-btn">Reset Password</button>
                </form>
                <?php endif; ?>
                
                <div class="back-link">
                    <a href="LoginUI.php">Back to Login</a>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        // Toggle password visibility
        function togglePasswordVisibility(inputId) {
            const passwordInput = document.getElementById(inputId);
            passwordInput.type = passwordInput.type === "password" ? "text" : "password";
        }
        
        // Hide success/error messages after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(function() {
                const errorMsg = document.querySelector('.error-message');
                const successMsg = document.querySelector('.success-message');
                if (errorMsg) errorMsg.style.display = 'none';
                if (successMsg) successMsg.style.display = 'none';
            }, 5000);
        });
    </script>
</body>
</html>
