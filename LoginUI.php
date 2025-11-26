<!DOCTYPE html>
<html lang="en">
<head>
<title>Compass - Login</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="LoginUI.css">
<!-- site icon -->
<link rel="icon" href="assets/compass.jpg" type="image/jpeg">
<!-- google Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="container">
        <div class="content-section">
            <div class="header-section">
                <h2 style="margin: 0; padding: 0; font-size: 40px">COMPASS </h2>
            </div>
            <!-- loginb and registration form are both already in the site, use of javascript to toggle between log in and registration -->
            <!-- login Form -->
            <div class="login-form-container" id="login-container">
                <h1>Login to Your Account </h1>
                
                <div class="error-message" id="error-message">
                    Invalid username or password. Please try again.
                </div>
                
                <form action="LoginConnect.php" method="post" id="login-form">
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Password</label>
                        <div style="position: relative;">
                            <input type="password" id="password" name="password" required>
                            <span style="position: absolute; right: 10px; top: 12px; cursor: pointer;" 
                                  onclick="togglePasswordVisibility('password')">
                                👁️
                            </span>
                        </div>
                    </div>
                      <button type="submit" name = "login" id= "loginsubmit-btn" class="submit-btn">LOGIN</button>
                </form>
                
                <div class="forgot-password-link" style="text-align: center; margin-top: 10px;">
                    <a href="ForgotPass.php" style="color: #993300; text-decoration: none; font-size: 14px;">Forgot Password?</a>
                </div>
                
                <div class="register-link">
                    <p>Don't have an account? <a href="#" id="show-register">Register Now</a></p>
                </div>
            </div>
            
            <!-- registration Form -->
            <div class="login-form-container" id="register-container" style="display: none;">
                <h1>Create an Account</h1>
                
                <div class="error-message" id="register-error-message">
                    Please fill all required fields.
                </div>
                
                <form action="LoginConnect.php" method="post" id="register-form">
                    <div class="form-group">
                        <label for="FirstName">First Name</label>
                        <input type="text" id="fname" name="FirstName" required>
                    </div>
                    <div class="form-group">
                        <label for="LastName">Last Name</label>
                        <input type="text" id="lname" name="LastName" required>
                    </div>
                    <div class="form-group">
                        <label for="Contact">Contact Number</label>
                        <input type="tel" id="phone" name="phone" placeholder="e.g. 09171234567 or +639171234567" pattern="^(09\d{9}|\+639\d{9})$" required>
                    </div>
                    <div class="form-group">
                        <label for="reg-username">Username</label>
                        <input type="text" id="reg-username" name="reg-username" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="reg-password">Password</label>
                        <div style="position: relative;">
                            <input type="password" id="reg-password" name="reg-password" required>
                            <span style="position: absolute; right: 10px; top: 12px; cursor: pointer;" 
                                  onclick="togglePasswordVisibility('reg-password')">
                                👁️
                            </span>
                        </div>
                    </div>
                    <input type="checkbox" id="agreeTerms" name="agreeTerms" value="agreed"> I agree to the <a href="termsandconditions.php">Terms & Conditions.</a>
                    <button type="submit" id= "registersubmit-btn" name = "register" class="submit-btn">REGISTER</button>
                </form>
                
                <div class="register-link">
                    <p>Already have an account? <a href="#" id="show-login">Login Here</a></p>
                </div>
            </div>
            
            <div style="text-align: center; margin-top: 40px;">
                <p>Access your personalized COMPASS experience</p>
                <p style="color: #993300; font-weight: 500;">Plan trips, save destinations, and share your travel experiences!</p>
            </div>
        </div>
    </div>    
    <script>
    document.addEventListener('DOMContentLoaded', function() {
    // Toggle Login/Register View
    document.getElementById('show-register').addEventListener('click', function(event) {
        event.preventDefault();
        document.getElementById('login-container').style.display = 'none';
        document.getElementById('register-container').style.display = 'block';
    });

    document.getElementById('show-login').addEventListener('click', function(event) {
        event.preventDefault();
        document.getElementById('register-container').style.display = 'none';
        document.getElementById('login-container').style.display = 'block';
    });

    // Login Validation
    document.getElementById('login-form').addEventListener('submit', function(event) {
        const username = document.getElementById('username').value.trim();
        const password = document.getElementById('password').value;

        if (username === '' || password === '') {
            document.getElementById('error-message').textContent = 'Please enter both username and password.';
            document.getElementById('error-message').style.display = 'block';
            event.preventDefault();
        }
    });

    // Clear error message when username changes (in case it's a different account)
    document.getElementById('username').addEventListener('input', function() {
        const lockedUsername = "<?php echo isset($_GET['username']) ? $_GET['username'] : ''; ?>";
        const currentUsername = this.value.trim();
        
        if (lockedUsername && currentUsername !== lockedUsername) {
            document.getElementById('error-message').style.display = 'none';
        }
    });

    // Registration Validation
    document.getElementById('register-form').addEventListener('submit', function(event) {
        const username = document.getElementById('reg-username').value.trim();
        const email = document.getElementById('email').value.trim();
        const password = document.getElementById('reg-password').value;

        if (username === '' || email === '' || password === '') {
            document.getElementById('register-error-message').textContent = 'Please fill all required fields.';
            document.getElementById('register-error-message').style.display = 'block';
            event.preventDefault();
        }
    });

    // Toggle password visibility
    window.togglePasswordVisibility = function(inputId) {
        const passwordInput = document.getElementById(inputId);
        passwordInput.type = passwordInput.type === "password" ? "text" : "password";
    };

    // Show/hide register submit button based on agreement
    const agreeTerms = document.getElementById('agreeTerms');
    const submitBtn = document.getElementById('registersubmit-btn');
    if (agreeTerms && submitBtn) {
        agreeTerms.addEventListener("change", function() {
            submitBtn.style.visibility = this.checked ? "visible" : "hidden";
        });
        submitBtn.style.visibility = agreeTerms.checked ? "visible" : "hidden";
    }

    // Check URL param to show register form
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('show') === 'register') {
    document.getElementById('login-container').style.display = 'none';
    document.getElementById('register-container').style.display = 'block';
}


    // Error handling from PHP
    <?php if (isset($_GET['error'])): ?>
        <?php if ($_GET['error'] == 1): ?>
            document.getElementById('error-message').style.display = 'block';
            <?php if (isset($_GET['attempts'])): ?>
                document.getElementById('error-message').textContent = 'Invalid password. Failed attempts: <?php echo $_GET['attempts']; ?> of 5.';
            <?php else: ?>
                document.getElementById('error-message').textContent = 'Invalid username or password. Please try again.';
            <?php endif; ?>        <?php elseif ($_GET['error'] == 'locked'): ?>
            document.getElementById('error-message').style.display = 'block';
            document.getElementById('error-message').style.backgroundColor = 'rgba(255, 0, 0, 0.1)';
            document.getElementById('error-message').style.borderLeftColor = '#ff0000';
            // Store the locked username in a variable
            const lockedUsername = "<?php echo isset($_GET['username']) ? $_GET['username'] : ''; ?>";
            const currentUsername = document.getElementById('username').value.trim();
            document.getElementById('error-message').textContent = 'Account "' + lockedUsername + '" is locked due to too many failed attempts. Try again in <?php echo $_GET['time']; ?> minutes.';
            
            // only disable submission if the current username matches the locked username
            document.getElementById('login-form').addEventListener('submit', function(event) {
                const enteredUsername = document.getElementById('username').value.trim();
                if (enteredUsername === lockedUsername) {
                    event.preventDefault();
                    document.getElementById('error-message').style.display = 'block';
                    document.getElementById('error-message').textContent = 'This account is still locked. Try again later or use a different account.';
                }
            });
        <?php elseif ($_GET['error'] == 2): ?>
            document.getElementById('register-container').style.display = 'block';
            document.getElementById('login-container').style.display = 'none';
            document.getElementById('register-error-message').style.display = 'block';
            document.getElementById('register-error-message').textContent = 'Username or email already exists. Please try different credentials.';
        <?php elseif ($_GET['error'] == 3): ?>
            document.getElementById('register-container').style.display = 'block';
            document.getElementById('login-container').style.display = 'none';
            document.getElementById('register-error-message').style.display = 'block';
            document.getElementById('register-error-message').textContent = 'Registration failed. Please try again later.';
        <?php elseif ($_GET['error'] == 'password'): ?>
            document.getElementById('register-container').style.display = 'block';
            document.getElementById('login-container').style.display = 'none';
            document.getElementById('register-error-message').style.display = 'block';
            document.getElementById('register-error-message').textContent = 'Password must be at least 8 characters long and include an uppercase letter, lowercase letter, number, and special character.';
        <?php endif; ?>
    <?php endif; ?>

    <?php if (isset($_GET['registration']) && $_GET['registration'] == 'success'): ?>
        document.getElementById('error-message').style.display = 'block';
        document.getElementById('error-message').style.backgroundColor = 'rgba(0, 128, 0, 0.1)';
        document.getElementById('error-message').style.borderLeftColor = '#008000';
        document.getElementById('error-message').style.color = '#008000';
        document.getElementById('error-message').textContent = 'Registration successful! Please login with your new credentials.';
    <?php endif; ?>
});
</script>
</body>
</html>