<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
</head>

<link rel="stylesheet" href="style.css">
<body>


    <nav>
        <ul>
            <li>
                <a href="login.php" style="background-color:palegreen      ; ">login</a>
                </style>
                <a href="register.php" style="background-color:lightblue ;">Register</a>
            </li>
        </ul>
    </nav>


    <h2>Register</h2>
    <div class="form-container">
    <form method="POST" action="">
        Name: <input type="text" name="name" required><br> 
        Email: <input type="email" name="email" required><br>
        Password: <input type="password" name="password" required><br>
        <input type="submit" value="Register">
    
    </form>
</div>


</body>
</html>


<?php

include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    // Hash the password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    // Use the $pdo from db.php
    $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (:name, :email, :password)");
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':password', $hashedPassword);
    $stmt-> execute();

    echo "<h1>Registration successful</h1>";
    
}
?>
