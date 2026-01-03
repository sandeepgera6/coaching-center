<?php
session_start();
require_once "config.php";

// Check if user is already logged in
if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true) {
    header("location: dashboard.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    if (empty($username) || empty($password)) {
        $_SESSION['login_err'] = "Please enter username and password.";
        header("location: index.php");
        exit;
    }

    $sql = "SELECT id, username, password, full_name, role FROM users WHERE username = :username";

    if ($stmt = $pdo->prepare($sql)) {
        $stmt->bindParam(":username", $username, PDO::PARAM_STR);

        if ($stmt->execute()) {
            if ($stmt->rowCount() == 1) {
                if ($row = $stmt->fetch()) {
                    $id = $row["id"];
                    $username = $row["username"];
                    $hashed_password = $row["password"];
                    $full_name = $row["full_name"];
                    $role = $row["role"];

                    if (password_verify($password, $hashed_password)) {
                        // Password is correct, so start a new session
                        session_start();

                        $_SESSION["loggedin"] = true;
                        $_SESSION["id"] = $id;
                        $_SESSION["username"] = $username;
                        $_SESSION["full_name"] = $full_name;
                        $_SESSION["role"] = $role;

                        header("location: dashboard.php");
                    } else {
                        $_SESSION['login_err'] = "Invalid username or password.";
                        header("location: index.php");
                    }
                }
            } else {
                $_SESSION['login_err'] = "Invalid username or password.";
                header("location: index.php");
            }
        } else {
            $_SESSION['login_err'] = "Oops! Something went wrong. Please try again later.";
            header("location: index.php");
        }

        unset($stmt);
    }
    unset($pdo);
}
?>