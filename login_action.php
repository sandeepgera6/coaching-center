<?php
require_once "config.php";

// Check if user is already logged in
if (is_logged_in()) {
    header("Location: dashboard.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"] ?? '');
    $password = $_POST["password"] ?? '';

    // Check rate limiting
    $rate_check = check_rate_limit($username);
    if (!$rate_check['allowed']) {
        $minutes = ceil($rate_check['remaining'] / 60);
        $_SESSION['login_err'] = "Too many failed attempts. Please try again in {$minutes} minute(s).";
        header("Location: index.php");
        exit;
    }

    if (empty($username) || empty($password)) {
        $_SESSION['login_err'] = "Please enter username and password.";
        header("Location: index.php");
        exit;
    }

    $sql = "SELECT id, username, password, full_name, role FROM users WHERE username = :username";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(":username", $username, PDO::PARAM_STR);

    if ($stmt->execute()) {
        if ($stmt->rowCount() == 1) {
            $row = $stmt->fetch();
            $id = $row["id"];
            $db_username = $row["username"];
            $hashed_password = $row["password"];
            $full_name = $row["full_name"];
            $role = $row["role"];

            if (password_verify($password, $hashed_password)) {
                // Password is correct - regenerate session ID to prevent session fixation
                session_regenerate_id(true);

                // Reset rate limiting on successful login
                reset_rate_limit($username);

                // Set session variables
                $_SESSION["loggedin"] = true;
                $_SESSION["id"] = $id;
                $_SESSION["username"] = $db_username;
                $_SESSION["full_name"] = $full_name;
                $_SESSION["role"] = $role;

                header("Location: dashboard.php");
                exit;
            } else {
                // Wrong password - record failed attempt
                record_failed_attempt($username);
                $_SESSION['login_err'] = "Invalid username or password.";
                header("Location: index.php");
                exit;
            }
        } else {
            // User not found - record failed attempt (use entered username to prevent enumeration)
            record_failed_attempt($username);
            $_SESSION['login_err'] = "Invalid username or password.";
            header("Location: index.php");
            exit;
        }
    } else {
        $_SESSION['login_err'] = "Oops! Something went wrong. Please try again later.";
        header("Location: index.php");
        exit;
    }
}

// Redirect to login if accessed directly
header("Location: index.php");
exit;
