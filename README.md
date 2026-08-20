# 🔐 Secure Login System with Admin Panel & CAPTCHA

A robust PHP authentication system featuring a modern "Glassmorphism" UI, role-based access control (Admin/User), and custom security features. 

![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)

**🚀 Live Demo:** [Insert Link if hosted, otherwise delete this line]

## ✨ Key Features

* **Secure Authentication:** * User Registration & Login with `password_hash` (Bcrypt).
    * Session-based state management.
* **Role-Based Access Control (RBAC):**
    * Separate dashboards for **Admins** and **Users**.
    * Secured Admin registration via PIN verification.
* **Security:**
    * **Custom CAPTCHA:** Dynamically generated image verification using PHP GD library to prevent bot spam.
    * **Password Strength Meter:** Real-time JS validation (Regex) enforcing strong password policies.
* **Modern UI/UX:**
    * Responsive Glassmorphism design.
    * Smooth CSS animations and transitions.
    * Interactive FAQ accordion.

## 🛠️ Tech Stack

* **Frontend:** HTML5, CSS3 (Flexbox, Animations), JavaScript (DOM Manipulation).
* **Backend:** PHP (Session handling, GD Library for images).
* **Database:** MySQL.
* **Server:** Apache (XAMPP/WAMP).

## ⚙️ Installation & Setup

1.  **Clone the repo:**
    ```bash
    git clone https://github.com/usmanqasim1468-cloud/php-login-system.git
    ```
2.  **Database Setup:**
    * Open phpMyAdmin and create a database named `users_db`.
    * Run the SQL command:
    ```sql
    CREATE TABLE users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(50) NOT NULL,
        email VARCHAR(100) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        role ENUM('user', 'admin') DEFAULT 'user'
    );
    ```
3.  **Configure:**
    * Check `config.php` to ensure your database credentials match (Default: root/empty).
4.  **Run:**
    * Place the project folder in your `htdocs` directory.
    * Open browser: `http://localhost/your-project-folder`

## 🔮 Future Improvements

* Implement **Prepared Statements** to further harden against SQL injection.
* Add "Forgot Password" functionality via email SMTP.
* Migrate Admin PIN to environment variables.

## 📄 License

This project is licensed under the MIT License — see the [LICENSE](LICENSE) file for details.

---
*Built as a comprehensive first project to explore full-stack web development principles.*
