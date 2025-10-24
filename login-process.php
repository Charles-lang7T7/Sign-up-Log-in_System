<?php
require_once('config.php');

if(isset($_POST['email']) && isset($_POST['password'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    error_log("Login attempt - Email: $email, Password: $password");
    
    // Validate inputs
    if(empty($email) || empty($password)) {
        echo 'Please fill in all fields.';
        exit();
    }
    
    // Get user from database
    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = $db->prepare($sql);
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if($user) {
        error_log("User found: " . print_r($user, true));
        error_log("Stored hash: " . $user['password']);
        error_log("Input password: " . $password);
        
        // Verify the password against the hashed password
        $verify_result = password_verify($password, $user['password']);
        error_log("Password verify result: " . ($verify_result ? 'TRUE' : 'FALSE'));
        
        if($verify_result) {
            // Password is correct - login successful
            session_start();
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['firstname'] = $user['firstname'];
            $_SESSION['email'] = $user['email'];
            
            echo 'Login successful!';
        } else {
            // Invalid password
            error_log("Password verification failed");
            echo 'Invalid email or password!';
        }
    } else {
        // User not found
        error_log("User not found with email: $email");
        echo 'Invalid email or password!';
    }
} else {
    echo 'No data received.';
}
?>