<?php

session_start();
if (!isset($_SESSION["loggedInUser"])) {
    header("Location: login.php");
    exit;
}

require "database.php";

$factions_result = $conn->query("SELECT * FROM factions");

$faction_id = $_GET['faction'] ?? null;

if ($faction_id) {
    $sql = "SELECT starships.*, factions.name AS faction
            FROM starships
            JOIN factions ON starships.faction_id = factions.id
            WHERE factions.id = $faction_id";
} else {
    $sql = "SELECT starships.*, factions.name AS faction
            FROM starships
            JOIN factions ON starships.faction_id = factions.id";
}

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Star Wars Ships</title>
</head>
<style>
body {
    font-family: Arial, sans-serif;
    background: #0b0f1a;
    color: #e6e6e6;
    margin: 0;
    padding: 20px;
}

form select {
    background: #111827;
    color: blue;
    border: 1px solid blue;
    padding: 10px;
    border-radius: 6px;
    font-size: 14px;
    margin-bottom: 20px;
    cursor: pointer;
}

.ship {
    background: #111827;
    border: 1px solid #1f2937;
    border-left: 4px solid blue;
    padding: 15px 20px;
    margin-bottom: 15px;
    border-radius: 8px;
    transition: 0.2s ease;
}

.ship:hover {
    transform: translateY(-3px);
    box-shadow: 0 4px 15px rgba(255, 232, 31, 0.2);
}

.ship h2 {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin: 0;
    font-size: 20px;
}

.ship a {
    background: blue;
    color: #000;
    padding: 6px 12px;
    border-radius: 6px;
    font-size: 13px;
    text-decoration: none;
    font-weight: bold;
    transition: 0.2s ease;
}

.ship a:hover {
    background: blue;
    transform: scale(1.05);
}

form button {
    margin-top: 20px;
    background: #ef4444;
    color: white;
    border: none;
    padding: 10px 15px;
    border-radius: 6px;
    cursor: pointer;
    transition: 0.2s ease;
}

form button:hover {
    background: #dc2626;
}
</style>
</head>
<body>

<form method="GET">
    <select name="faction" onchange="this.form.submit()">
        <option value="">-- Kies een faction --</option>

        <?php while ($faction = $factions_result->fetch_assoc()): ?>
            <option value="<?= $faction['id']; ?>"
                <?= ($faction_id == $faction['id']) ? 'selected' : '' ?>>
                <?= $faction['name']; ?>
            </option>
        <?php endwhile; ?>

    </select>
</form>

<?php while ($ship = $result->fetch_assoc()): ?>

    <div class="ship">

        <h2>
            <?= $ship['name']; ?>
            <a href="starships.php?id=<?= $ship['id']; ?>">Details</a>
        </h2>

    </div>

    <?php endwhile; ?>

    <form action="logout.php" method="POST">
    <button type="submit">Uitloggen</button>
</form>