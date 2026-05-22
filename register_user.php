<?php
session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $confirm_password = trim($_POST['confirm_password'] ?? '');

    // Validate required fields
    if (!$name || !$email || !$phone || !$password || !$confirm_password) {
        header('Location: register_form.php?error=' . urlencode('All fields are required.'));
        exit;
    }

    if ($password !== $confirm_password) {
        header('Location: register_form.php?error=' . urlencode('Passwords do not match.'));
        exit;
    }

    // Check if email already exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        header('Location: register_form.php?error=' . urlencode('Email already registered.'));
        exit;
    }

    // Optionally validate phone format here (digits only, length, etc.)

    // Hash the password
    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

    // Insert user into DB including phone
    $stmt = $pdo->prepare("INSERT INTO users (name, email, phone, password) VALUES (?, ?, ?, ?)");
    $success = $stmt->execute([$name, $email, $phone, $hashedPassword]);

    if ($success) {
        header('Location: login_form.php?success=' . urlencode('Registration successful! Please log in.'));
        exit;
    } else {
        header('Location: register_form.php?error=' . urlencode('Registration failed. Please try again.'));
        exit;
    }
} else {
    die('Invalid request.');
}
