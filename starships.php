<?php

require "database.php";

$id = $_GET['id'] ?? null;

if ($id) {
    $stmt = $conn->prepare("SELECT starships.*, factions.name AS faction
                            FROM starships
                            JOIN factions ON starships.faction_id = factions.id
                            WHERE starships.id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    }

?>
<!DOCTYPE html>
<html>
<head>
    <title>Star Wars Ships</title>
    <style>body {
    font-family: Arial, sans-serif;
    background: #0b0f1a;
    color: #e6e6e6;
    margin: 0;
    padding: 20px;
}

h1:first-of-type {
    text-align: center;
    color: blue;
    margin-bottom: 30px;
}

.ship-detail {
    max-width: 800px;
    margin: 0 auto;
    background: #111827;
    border: 1px solid #1f2937;
    border-left: 5px solid blue;
    border-radius: 10px;
    padding: 25px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.5);
}

.ship-detail h1 {
    margin-top: 0;
    color: blue;
}

.ship-detail p {
    margin: 8px 0;
    font-size: 15px;
}

.ship-detail p strong {
    color: #9ca3af;
}

.ship-detail img {
    display: block;
    margin: 20px auto;
    border-radius: 10px;
    max-width: 100%;
    border: 2px solid #1f2937;
}

a {
    display: inline-block;
    margin-top: 20px;
    text-decoration: none;
    background: blue;
    color: #000;
    padding: 8px 14px;
    border-radius: 6px;
    font-weight: bold;
    transition: 0.2s ease;
}

a:hover {
    background: blue;
    transform: scale(1.05);
}</style>
</head>
<body>

<h1>Star Wars Fleet</h1>

    <?php $ship = $result->fetch_assoc();?>

    <div class="ship-detail">

    <h1><?= $ship['name']; ?></h1>
    <p><strong>Model:</strong> <?= $ship['model']; ?></p>
    <p><strong>Faction:</strong> <?= $ship['faction']; ?></p>
    <p><strong>Manufacturer:</strong> <?= $ship['manufacturer']; ?></p>
    <p><strong>Crew:</strong> <?= $ship['crew']; ?></p>
    <p><strong>Passengers:</strong> <?= $ship['passengers']; ?></p>
    <p><strong>Class:</strong> <?= $ship['starship_class']; ?></p>

    <img src="<?= $ship['image']; ?>" alt="<?= $ship['name']; ?>">

    <a href="index.php">← Terug</a>

</div>

</body>
</html>
