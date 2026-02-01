<?php
/* ---------------------------------------------------
   MAIN INTERFACE (LOGIN/REGISTER/FAQ)
   ---------------------------------------------------
*/
session_start();

// Retrieve error messages and active form state from session
$errors = [
    'login' => $_SESSION['login_error'] ?? '',
    'register' => $_SESSION['register_error'] ?? ''
];
$activeForm = $_SESSION['active_form'] ?? 'login';

// Clear session messages so they don't persist on refresh
session_unset();

// Helper: Displays error HTML only if an error exists
function showError($error) {
    return !empty($error) ? "<p class='error-message'>$error</p>" : '';
}

// Helper: Adds 'active' class to the correct form
function isActiveForm($formName, $activeForm) {
    return $formName === $activeForm ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login & Register</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="container">
        
        <div class="form-box <?= isActiveForm('login', $activeForm); ?>" id="login-form">
            <form action="login_register.php" method="post">
                <h2>Login</h2>
                <?= showError($errors['login']); ?>
                
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                
                <div class="captcha-box">
                    <img src="captcha.php" alt="Captcha" id="captcha-img" onclick="refreshCaptcha()" title="Click to refresh">
                    <input type="text" name="captcha" placeholder="Code" required autocomplete="off">
                </div>

                <button type="submit" name="login">Login</button>
                
                <p><a href="#" onclick="showFAQ()">FAQs</a></p>

                <div class="social-icons">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                </div>

                <p style="margin-top:15px;">Don't have an account? <a href="#" onclick="showForm('register-form')">Register</a></p>
            </form>
        </div>

        <div class="form-box <?= isActiveForm('register', $activeForm); ?>" id="register-form">
            <form action="login_register.php" method="post">
                <h2>Register</h2>
                <?= showError($errors['register']); ?>
                
                <input type="text" name="name" placeholder="Name" required>
                <input type="email" name="email" placeholder="Email" required>
                
                <input type="password" name="password" id="reg-password" placeholder="Password" required>
                <span id="pass-message"></span>
                
                <select name="role" id="role-select" required>
                    <option value="">--Select Role--</option>
                    <option value="user">User</option>
                    <option value="admin">Admin</option>
                </select>
                
                <input type="password" name="admin_pin" id="admin-pin" placeholder="Enter Admin PIN" style="display: none;">
                
                <button type="submit" name="register" id="reg-btn">Register</button>
                
                <p><a href="#" onclick="showFAQ()">FAQs</a></p>

                <div class="social-icons">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                </div>

                <p style="margin-top:15px;">Already have an account? <a href="#" onclick="showForm('login-form')">Login</a></p>
            </form>
        </div>

        <div class="form-box" id="faq-form">
            <button type="button" class="back-btn" onclick="goBackFromFAQ()">← Back</button>
            <h2>FAQs</h2>
            
            <div class="faq-item">
                <div class="faq-question">What is the strong password policy? <i class="fas fa-chevron-down"></i></div>
                <div class="faq-answer">A strong password must be at least 8 characters long, contain uppercase and lowercase letters, a number, and a special character.</div>
            </div>

            <div class="faq-item">
                <div class="faq-question">Why is an Admin PIN required? <i class="fas fa-chevron-down"></i></div>
                <div class="faq-answer">The core purpose of the admin pin is to make sure that no unauthorized person could register as an admin.</div>
            </div>

            <div class="faq-item">
                <div class="faq-question">What is the purpose of the CAPTCHA code? <i class="fas fa-chevron-down"></i></div>
                <div class="faq-answer">The CAPTCHA code ensures that the user is a human and not a bot, protecting the system from automated spam and brute-force attacks.</div>
            </div>

            <div class="faq-item">
                <div class="faq-question">How can I contact you? <i class="fas fa-chevron-down"></i></div>
                <div class="faq-answer">You can reach us through our social media handles listed at the bottom of the page.</div>
            </div>

            <div class="social-icons">
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
            </div>
        </div>

    </div>

    <script src="script.js"></script>
</body>
</html>