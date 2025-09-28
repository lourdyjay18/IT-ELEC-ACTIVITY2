<!DOCTYPE html>
<html>
<head>
    <title>User Login</title>
</head>
<link rel="stylesheet" href="style.css">

    <nav>
        <ul>
            <li>
                <a href="login.php" style="background-color:palegreen; ">login</a>
                </style>
                <a href="register.php" style="background-color:lightblue ;">Register</a>
            </li>
        </ul>
    </nav>

    <h2>Login</h2>
    <div class="form-container">
        <form method="POST" action="">
        Email: <input type="email" name="email" required><br>
        Password: <input type="password" name="password" required><br>
        <input type="submit" value="Login">
    
    </form>
</div>
</body>
</html>


<?php

include 'db.php';

session_start();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Use the $pdo from db.php
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email");
    $stmt->bindParam(':email', $email);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Verify the password
    if (!password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['name'];
        echo "<h1 class='success-message'>login successful. welcome " . htmlspecialchars($user['name']) . "</h1>";
}
    else{
        echo "invalid login";
    }
}
?>
