<?php
session_start();

// Include database config
include('includes/config.php');

// Connect to the database
$mysqli = new mysqli('localhost', 'root', '', 'invoicemgsys', 3307);

// Check connection
if ($mysqli->connect_error) {
	die("Connection failed: " . $mysqli->connect_error);
}

// Check if user is logged in
if (!isset($_SESSION['login_username'])) {
	header("Location: index.php");
	exit(); // Make sure to stop further execution
}

// Your protected page content goes here
echo "Welcome, " . htmlspecialchars($_SESSION['login_username']) . "!";
