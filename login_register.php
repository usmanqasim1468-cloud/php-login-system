<?php
/* ---------------------------------------------------
   BACKEND LOGIC HANDLER
   ---------------------------------------------------
   Processes Login and Registration forms.
*/

session_start();
require_once 'config.php';

// ==========================================
// 1. HANDLE REGISTRATION
// ==========================================
if(isset($_POST['register'])) {
    // Sanitize and assign variables
    $name = $_POST['name'];
    $email = $_POST['email'];
    // Hash the password for security
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    // --- CHECK ADMIN PIN ---
    // If the user tries to register as Admin, verify the PIN.
    if ($role === 'admin') {
        // Ensure PIN is set and equals '000000'
        if (!isset($_POST['admin_pin']) || $_POST['admin_pin'] !== '000000') {
            $_SESSION['register_error'] = 'Invalid Admin PIN!';
            $_SESSION['active_form'] = 'register'; // Keep register form open
            header("Location: index.php");
            exit();
        }
    }

    // --- CHECK IF EMAIL EXISTS ---
    $checkEmail = $conn->query("SELECT email FROM users WHERE email = '$email'");
    if ($checkEmail->num_rows > 0) {
        $_SESSION['register_error'] = 'Email is already registered!';
        $_SESSION['active_form'] = 'register';
    } else {
        // Insert new user into database
        $conn->query("INSERT INTO users (name, email, password, role) VALUES ('$name', '$email', '$password', '$role')");
        $_SESSION['active_form'] = 'login'; // Switch to login form on success
    }

    header("Location: index.php");
    exit();
}

// ==========================================
// 2. HANDLE LOGIN
// ==========================================
if(isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $captcha = $_POST['captcha']; 

    // --- CHECK CAPTCHA ---
    if($captcha != $_SESSION['captcha_code']) {
        $_SESSION['login_error'] = 'Incorrect CAPTCHA code!';
        $_SESSION['active_form'] = 'login';
        header("Location: index.php");
        exit();
    }

    // --- VERIFY CREDENTIALS ---
    $result = $conn->query("SELECT * FROM users WHERE email = '$email'");
    
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        // Verify hashed password
        if (password_verify($password, $user['password'])) {
            // Login Success: Set Session Variables
            $_SESSION['name'] = $user['name'];
            $_SESSION['email'] = $user['email'];

            // Redirect based on role
            if ($user['role'] === 'admin') {
                header("Location: admin_page.php");
            } else {
                header("Location: user_page.php");
            }
            exit();
        }
    }

    // Login Failed
    $_SESSION['login_error'] = 'Incorrect email or password';
    $_SESSION['active_form'] = 'login';
    header("Location: index.php");
    exit();
}
?>