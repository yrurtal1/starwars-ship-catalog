<?php

session_start();
include_once("database.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = $_POST["username"];
    $email = $_POST["email"];
    $password = $_POST["password"];

    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

$stmt = $conn->prepare("
    INSERT INTO users (username, email, password)
    VALUES (?, ?, ?)
");

$stmt->bind_param("sss", $username, $email, $password);
$stmt->execute();

    $_SESSION["success"] = "Account aangemaakt! Je kunt nu inloggen.";

    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>
<style>body {
    font-family: Arial, sans-serif;
    background: #0b0f1a;
    color: #e6e6e6;
    margin: 0;
    height: 100vh;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
}

h2 {
    color: blue;
    margin-bottom: 20px;
}

form {
    background: #111827;
    padding: 25px;
    border-radius: 10px;
    border: 1px solid #1f2937;
    border-top: 4px solid blue;
    width: 300px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.6);
}

form div {
    margin-bottom: 15px;
}

label {
    font-size: 14px;
    color: #9ca3af;
}

input {
    width: 100%;
    padding: 10px;
    margin-top: 5px;
    border-radius: 6px;
    border: 1px solid #374151;
    background: #0b0f1a;
    color: #fff;
    outline: none;
    transition: 0.2s ease;
}

input:focus {
    border-color: blue;
    box-shadow: 0 0 8px rgba(255, 232, 31, 0.3);
}

button {
    width: 100%;
    background: blue;
    color: #000;
    padding: 10px;
    border: none;
    border-radius: 6px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.2s ease;
}

button:hover {
    background: blue;
    transform: scale(1.03);
}

a {
    color: blue;
    text-decoration: none;
}

a:hover {
    text-decoration: underline;
}

p {
    margin-top: 15px;
    text-align: center;
}

p[style*="green"] {
    color: #22c55e !important;
    margin-bottom: 10px;
    text-align: center;
}</style>
</head>
<body>

<h2>Register</h2>

<form method="POST">

<div>
<label>Username</label>
<input type="text" name="username" required>
</div>

<div>
<label>Email</label>
<input type="email" name="email" required>
</div>

<div>
<label>Password</label>
<input type="password" name="password" required>
</div>

<button type="submit">Register</button>

</form>

<p>Heb je al een account? <a href="login.php">Login</a></p>

</body>
</html>