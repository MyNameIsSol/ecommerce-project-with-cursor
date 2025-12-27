<?php
session_start();
require_once 'connection.php';

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        // Validate required fields
        $required_fields = ['firstname', 'lastname', 'email', 'phone', 'password', 'terms'];
        foreach ($required_fields as $field) {
            if (!isset($_POST[$field]) || empty(trim($_POST[$field]))) {
                throw new Exception("All fields are required");
            }
        }

        // Validate email format
        if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Invalid email format");
        }

        // Validate phone number (basic validation)
        if (!preg_match("/^[0-9]{10,15}$/", $_POST['phone'])) {
            throw new Exception("Invalid phone number format");
        }

        // Check if email already exists
        $stmt = $conn->prepare("SELECT userid FROM users WHERE email = ?");
        $stmt->bind_param("s", $_POST['email']);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            throw new Exception("Email already exists");
        }

        // Sanitize and prepare data
        $firstname = $conn->real_escape_string(trim($_POST['firstname']));
        $lastname = $conn->real_escape_string(trim($_POST['lastname']));
        $email = $conn->real_escape_string(trim($_POST['email']));
        $phone = $conn->real_escape_string(trim($_POST['phone']));
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $terms = $conn->real_escape_string($_POST['terms']);

        // Prepare and execute the insert statement
        $stmt = $conn->prepare("INSERT INTO users (firstname, lastname, email, phone, password, terms, status) 
                              VALUES (?, ?, ?, ?, ?, ?, 'active')");
        
        $stmt->bind_param("ssssss", $firstname, $lastname, $email, $phone, $password, $terms);
        
        if ($stmt->execute()) {
            // Redirect to login page with success message
            header("Location: ../login.php?success=Account created successfully! Please login.");
            exit();
        } else {
            throw new Exception("Failed to create account");
        }

    } catch (Exception $e) {
        header("Location: ../signup.php?error=" . urlencode($e->getMessage()));
        exit();
    }
} else {
    // If not POST request, redirect to signup page
    header("Location: ../signup.php");
    exit();
}

$conn->close();
?>