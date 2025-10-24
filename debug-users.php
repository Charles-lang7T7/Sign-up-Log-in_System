<?php
require_once('config.php');

$sql = "SELECT id, firstname, email, phone, password, LENGTH(password) as pwd_length FROM users";
$stmt = $db->prepare($sql);
$stmt->execute();
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<h2>Users in Database:</h2>";
echo "<table border='1'>";
echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Password Length</th><th>Password Hash</th></tr>";
foreach($users as $user) {
    echo "<tr>";
    echo "<td>{$user['id']}</td>";
    echo "<td>{$user['firstname']}</td>";
    echo "<td>{$user['email']}</td>";
    echo "<td>{$user['phone']}</td>";
    echo "<td>{$user['pwd_length']}</td>";
    echo "<td>{$user['password']}</td>";
    echo "</tr>";
}
echo "</table>";
?>