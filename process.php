<?php 
require_once('config.php');

if(isset($_POST)){

    $firstname       = trim($_POST['firstname']);
    $email           = trim($_POST['email']);
    $phone           = trim($_POST['phone']);
    $password        = $_POST['password'];
    $repeat_password = $_POST['repeatPassword'];

    // === VALIDATION SECTION ===
    
    // Validate firstname
    if(empty($firstname) || strlen($firstname) < 2){
        echo 'First name must be at least 2 characters long.';
        exit();
    }

    // Validate email format
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        echo 'Invalid email format.';
        exit();
    }

    // Validate phone number (basic check)
    $clean_phone = preg_replace('/[^0-9]/', '', $phone);
    if(strlen($clean_phone) < 10){
        echo 'Phone number must be at least 10 digits.';
        exit();
    }

    // Validate password strength - CHANGED TO 8 CHARACTERS
    if(strlen($password) < 8){
        echo 'Password must be at least 8 characters long.';
        exit();
    }

    // Check for at least one number and one letter
    if(!preg_match('/[0-9]/', $password) || !preg_match('/[a-zA-Z]/', $password)){
        echo 'Password must contain at least one letter and one number.';
        exit();
    }

    // Check if passwords match
    if($password !== $repeat_password){
        echo 'Passwords do not match.';
        exit();
    }

    // === DATABASE OPERATIONS ===
    
    // Check if email already exists
    $check_sql = "SELECT id FROM users WHERE email = ?";
    $check_stmt = $db->prepare($check_sql);
    $check_stmt->execute([$email]);
    
    if($check_stmt->rowCount() > 0){
        echo 'Email already exists.';
        exit();
    }

    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (firstname, email, phone, password) VALUES (?,?,?,?)";
    $stmtinsert = $db->prepare($sql);
    $result = $stmtinsert->execute([$firstname, $email, $phone, $hashed_password]);
    
    if($result){
        echo 'Successfully saved.';
    } else {
        echo 'There were errors while saving the data.';
    }
} else {
    echo 'No data received.';
}
?>