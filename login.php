<?php
session_start();
require_once("database.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = $_POST["username"];
    $password = $_POST["password"];

    $stmt = $conn->prepare("
        SELECT * FROM users WHERE username = ?
    ");

    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("s", $username);

    $stmt->execute();

    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user["password"])) {

        $_SESSION["loggedInUser"] = $user["id"];

        header("Location: index.php");
        exit;
    }

    $error = "Gebruikersnaam of wachtwoord klopt niet.";
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Login</title>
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
    width: 280px;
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
}

p[style] {
    color: #ef4444 !important;
    margin-top: 10px;
    text-align: center;
}

body > p {
    margin-top: 15px;
}

a {
    color: blue;
    text-decoration: none;
}

a:hover {
    text-decoration: underline;
}</style>
</head>

<body>

    <h2>Login</h2>

    <form method="POST">

        <div>
            <label>Username</label>
            <input type="text" name="username" required>
        </div>

        <div>
            <label>Password</label>
            <input type="password" name="password" required>
        </div>

        <button type="submit">Login</button>

    </form>

    <?php if (isset($error)) { ?>
        <p style="color:red"><?= $error ?></p>
    <?php } ?>

    <p>Nog geen account? <a href="register.php">Register</a></p>

</body>

</html>
