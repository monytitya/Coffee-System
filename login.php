<?php
include('header.php');

// Start session
session_start();

// Connect to the database
$mysqli = new mysqli('localhost', 'root', '', 'invoicemgsys', 3307);

// Check for connection error
if ($mysqli->connect_error) {
    die('Error: (' . $mysqli->connect_errno . ') ' . $mysqli->connect_error);
}

if (!empty($_POST['username']) && !empty($_POST['password'])) {
    $username = mysqli_real_escape_string($mysqli, $_POST['username']);
    $password = mysqli_real_escape_string($mysqli, $_POST['password']);

    // Fetch user by username only
    $result = $mysqli->query("SELECT * FROM `users` WHERE username = '$username'");

    if ($result && $result->num_rows > 0) {
        $row = mysqli_fetch_array($result);

        // Use password_verify to check hashed password
        if (password_verify($password, $row['password'])) {
            $_SESSION['login_username'] = $row['username'];
            echo 1; // success
        } else {
            echo 0; // wrong password
        }
    } else {
        echo 0; // user not found
    }
} else {
    // Redirect to login if empty fields
    header("Location: index.php");
    exit();
}

include('footer.php');
