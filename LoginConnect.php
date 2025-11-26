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

// Registration form handling
if (isset($_POST['register'])) {
    $firstName = $conn->real_escape_string($_POST['FirstName']);
    $_SESSION['FirstName'] = $_POST['FirstName']; // Set session variable separately
    $lastName = $conn->real_escape_string($_POST['LastName']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $username = $conn->real_escape_string($_POST['reg-username']);
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['reg-password'];

    // Password strength validation
    $uppercase = preg_match('@[A-Z]@', $password);
    $lowercase = preg_match('@[a-z]@', $password);
    $number    = preg_match('@[0-9]@', $password);
    $specialChars = preg_match('@[^\w]@', $password);

    if (!$uppercase || !$lowercase || !$number || !$specialChars || strlen($password) < 8) {
        header("Location: LoginUI.php?error=password");
        exit();
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Check for existing user/email
    $checkExisting = $conn->prepare("SELECT * FROM accounts WHERE email = ? OR username = ?");
    $checkExisting->bind_param("ss", $email, $username);
    $checkExisting->execute();
    $result = $checkExisting->get_result();

    if ($result->num_rows > 0) {
        // Close the result before redirect
        $result->close();
        $checkExisting->close();
        
        header("Location: LoginUI.php?error=2"); // Email or username already exists
        exit();
    }
    
    // Close the previous result and statement
    $result->close();
    $checkExisting->close();

    // Insert new account
    $stmt = $conn->prepare("INSERT INTO accounts (FirstName, LastName, phone, username, email, password) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $firstName, $lastName, $phone, $username, $email, $hashedPassword);
    
    if ($stmt->execute()) {
        $stmt->close();
        header("Location: LoginUI.php?registration=success");
        exit();
    } else {
        $stmt->close();
        header("Location: LoginUI.php?error=3");
        exit();
    }
}

// Login form handling
if (isset($_POST['login'])) {
    $username = $conn->real_escape_string($_POST['username']);
    $password = $_POST['password'];
    
    // Use prepared statement for login too
    $stmt = $conn->prepare("SELECT * FROM accounts WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        
        // Check if account is locked out
        $lockout_time = isset($row['lockout_time']) ? strtotime($row['lockout_time']) : 0;
        $current_time = time();
          // If lockout_time is in the future, account is still locked
        if ($lockout_time > $current_time) {
            $remaining_minutes = ceil(($lockout_time - $current_time) / 60);
            // Close resources before redirect
            $result->close();
            $stmt->close();
            $conn->close();
            
            header("Location: LoginUI.php?error=locked&time=" . $remaining_minutes . "&username=" . urlencode($username));
            exit();
        }
        
        // Verify password
        if (password_verify($password, $row['password'])) {
            // Password correct, reset failed attempts
            $reset_stmt = $conn->prepare("UPDATE accounts SET failed_attempts = 0, lockout_time = NULL WHERE username = ?");
            $reset_stmt->bind_param("s", $username);
            $reset_stmt->execute();
            $reset_stmt->close();
            
            $_SESSION['username'] = $username;
            $_SESSION['loggedin'] = true;
            $_SESSION['FirstName'] = $row['FirstName']; // Store first name in session
            
            // Close resources before redirect
            $result->close();
            $stmt->close();
            $conn->close();
            
            header("Location: CompassHome.php");
            exit();
        } else {
            // Password incorrect, increment failed attempts
            $failed_attempts = isset($row['failed_attempts']) ? $row['failed_attempts'] + 1 : 1;
            
            // If 5 or more failed attempts, lock the account for 30 minutes
            if ($failed_attempts >= 5) {
                $lockout_time = date('Y-m-d H:i:s', strtotime('+30 minutes'));
                $update_stmt = $conn->prepare("UPDATE accounts SET failed_attempts = ?, lockout_time = ? WHERE username = ?");
                $update_stmt->bind_param("iss", $failed_attempts, $lockout_time, $username);
            } else {
                $update_stmt = $conn->prepare("UPDATE accounts SET failed_attempts = ? WHERE username = ?");
                $update_stmt->bind_param("is", $failed_attempts, $username);
            }
            
            $update_stmt->execute();
            $update_stmt->close();
            
            // Close resources before redirect
            $result->close();
            $stmt->close();
            $conn->close();
              if ($failed_attempts >= 5) {
                header("Location: LoginUI.php?error=locked&time=30&username=" . urlencode($username));
            } else {
                header("Location: LoginUI.php?error=1&attempts=" . $failed_attempts); // Invalid password
            }
            exit();
        }
    } else {
        // Username not found - we don't increment any counter here as it's not tied to an account
        // Close resources before redirect
        $result->close();
        $stmt->close();
        $conn->close();
        
        header("Location: LoginUI.php?error=1"); // User not found
        exit();
    }
}

// Close connection if we get here
$conn->close();
?>