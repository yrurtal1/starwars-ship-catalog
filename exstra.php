<?php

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
    background: linear-gradient(to bottom, #0b0f1a, #000);
    color: white;
    margin: 0;
    padding: 20px;
}

h1 {
    text-align: center;
    color: #ffe81f; 
}


form {
    text-align: center;
    margin-bottom: 20px;
}

select {
    padding: 10px;
    border-radius: 5px;
    border: none;
    font-size: 16px;
}


.container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
}


.ship {
    background: #111;
    border: 1px solid #333;
    border-radius: 10px;
    padding: 15px;
    transition: 0.3s;
}

.ship:hover {
    transform: scale(1.05);
    border-color: #ffe81f;
}


.ship h2 {
    margin-top: 0;
    color: #ffe81f;
}


.ship p {
    margin: 5px 0;
}


a {
    color: #ffe81f;
    text-decoration: none;
    display: block;
    text-align: center;
    margin-bottom: 20px;
}


img {
    width: 40%;
    border-radius: 8px;
    margin-bottom: 10px;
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

    <div>
        <img src="<?= $ship['image']; ?>" alt="<?= $ship['name']; ?>">
        <h2><?= $ship['name']; ?></h2>
        <p>Model: <?= $ship['model']; ?></p>
        <p>Faction: <?= $ship['faction']; ?></p>
        <p>Manufacturer: <?= $ship['manufacturer']; ?></p>
        <p>Crew: <?= $ship['crew']; ?></p>
        <p>Passengers: <?= $ship['passengers']; ?></p>
        <p>Class: <?= $ship['starship_class']; ?></p>
    </div>

<?php endwhile; ?>