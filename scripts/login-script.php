<?php
session_start();
$conn = require_once 'connection.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if email and password are set
    if (!isset($_POST['email']) || !isset($_POST['password'])) {
        header("Location: ../login.php?error=missing_fields");
        exit();
    }
    // Sanitize inputs
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];
    $remember = isset($_POST['remember']) ? true : false;
    // First check admin table
    $sql = "SELECT * FROM admins WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $admin = $result->fetch_assoc();
        
        // Verify admin password
        if (password_verify($password, $admin['password'])) {
            // Update last login timestamp
            $updateSql = "UPDATE admins SET last_login = NOW() WHERE admin_id = ?";
            $stmt = $conn->prepare($updateSql);
            $stmt->bind_param("i", $admin['admin_id']);
            $stmt->execute();
            // Set admin session variables
            $_SESSION['admin_id'] = $admin['admin_id'];
            $_SESSION['firstname'] = $admin['firstname'];
            $_SESSION['lastname'] = $admin['lastname'];
            $_SESSION['email'] = $admin['email'];
            $_SESSION['is_admin'] = true;
            $_SESSION['logged_in'] = true;
            // Set remember me cookie if checked
            if ($remember) {
                $token = bin2hex(random_bytes(32));
                setcookie('remember_token', $token, time() + (30 * 24 * 60 * 60), '/', null, true, true);
                
                // Store token in database
                $updateToken = "UPDATE admins SET remember_token = ? WHERE admin_id = ?";
                $stmt = $conn->prepare($updateToken);
                $stmt->bind_param("si", $token, $admin['admin_id']);
                $stmt->execute();
            }
            // Redirect to admin dashboard
            header("Location: ../admin/index.php");
            exit();
        } else {
            header("Location: ../login.php?error=Invalid email or password");
            exit();
        }
    } else {
        // Check if user exists
        $sql = "SELECT * FROM users WHERE email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            
            // Verify password
            if (password_verify($password, $user['password'])) {
                // Update last login timestamp
                $updateSql = "UPDATE users SET last_login = NOW() WHERE userid = ?";
                $stmt = $conn->prepare($updateSql);
                $stmt->bind_param("i", $user['userid']);
                $stmt->execute();

                // Set session variables
                $_SESSION['user_id'] = $user['userid'];
                $_SESSION['firstname'] = $user['firstname'];
                $_SESSION['lastname'] = $user['lastname'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['logged_in'] = true;

                // Set remember me cookie if checked
                if ($remember) {
                    $token = bin2hex(random_bytes(32));
                    setcookie('remember_token', $token, time() + (30 * 24 * 60 * 60), '/', null, true, true);
                    // Store token in database
                    $updateToken = "UPDATE users SET remember_token = ? WHERE userid = ?";
                    $stmt = $conn->prepare($updateToken);
                    $stmt->bind_param("si", $token, $user['userid']);
                    $stmt->execute();
                }
                // Redirect to dashboard
                header("Location: ../user/dashboard.php");
                exit();
            } else {
                header("Location: ../login.php?error=Invalid email or password");
                exit();
            }
        } else {
            header("Location: ../login.php?error=Invalid email or password");
            exit();
        }
    }
}
$conn->close();
?>
