<?php

require "database.php";

$api_url = "https://swapi.info/api/starships";
$json = file_get_contents($api_url);
$data = json_decode($json, true);

foreach ($data as $ship) {

    $name = $ship['name'];
    $model = $ship['model'];
    $manufacturer = $ship['manufacturer'];
    $crew = $ship['crew'];
    $passengers = $ship['passengers'];
    $class = $ship['starship_class'];

    $faction_id = 5;

$name = strtolower($name);
$manufacturer = strtolower($manufacturer);
$class = strtolower($class);

if (
    strpos($name, "imperial") !== false ||
    strpos($name, "death star") !== false ||
    strpos($name, "executor") !== false ||
    strpos($class, "star destroyer") !== false ||
    strpos($manufacturer, "sienar") !== false
) {
    $faction_id = 2;
}

elseif (
    strpos($name, "x-wing") !== false ||
    strpos($name, "y-wing") !== false ||
    strpos($name, "a-wing") !== false ||
    strpos($name, "b-wing") !== false ||
    strpos($name, "millennium falcon") !== false ||
    strpos($manufacturer, "mon calamari") !== false
) {
    $faction_id = 3;
}

elseif (
    strpos($name, "venator") !== false ||
    strpos($name, "republic") !== false ||
    strpos($name, "jedi") !== false ||
    strpos($name, "arc-170") !== false ||
    strpos($name, "v-wing") !== false
) {
    $faction_id = 1;
}

elseif (
    strpos($name, "droid") !== false ||
    strpos($name, "trade federation") !== false ||
    strpos($name, "banking clan") !== false ||
    strpos($name, "belbullab") !== false ||
    strpos($manufacturer, "haor chall") !== false
) {
    $faction_id = 4;
}

    $sql = "INSERT INTO starships 
            (name, model, manufacturer, crew, passengers, starship_class, faction_id)
            VALUES 
            ('$name', '$model', '$manufacturer', '$crew', '$passengers', '$class', '$faction_id')";

    $conn->query($sql);
}
$photos = [
    'Star Destroyer' => 'images/Star Destroyer.jpg',
    'CR90 corvette' => 'images/corvette.jpg',
    'Sentinel-class landing craft' => 'images/landing craft.jpg',
    'Death Star' => 'images/deathstar.jpg',
    'Millennium Falcon' => 'images/Millennium_Falcon.jpg',
    'Y-wing' => 'images/y wing.jpg',
    'X-wing' => 'images/X-Wing.jpg',
    'TIE Advanced x1' => 'images/TIE_Advanced.jpg',
    'Executor' => 'images/Executor_BF2.jpg',
    'Rebel transport' => 'images/Rebel transport.jpg',
    'Slave 1' => 'images/Slave 1.jpg',
    'Imperial shuttle' => 'images/Imperial shuttle.jpg',
    'EF76 Nebulon-B escort frigate' => 'images/EF76 Nebulon-B escort frigate.jpg',
    'Calamari Cruiser' => 'images/Calamari Cruiser.jpg',
    'A-wing' => 'images/A-wing.jpg',
    'B-wing' => 'images/B-wing.jpg',
    'Republic Cruiser' => 'images/Republic Cruiser.jpg',
    'Droid control ship' => 'images/Droid control ship.jpg',
    'Naboo fighter' => 'images/Naboo fighter.jpg',
    'Naboo Royal Starship' => 'images/Naboo Royal Starship.jpg',
    'Scimitar' => 'images/Scimitar.jpg',
    'J-type diplomatic barge' => 'images/J-type diplomatic barge.jpg',
    'AA-9 Coruscant freighter' => 'images/AA-9 Coruscant freighter.jpg',
    'Jedi starfighter' => 'images/Jedi starfighter.jpg',
    'H-type Nubian yacht' => 'images/H-type Nubian yacht.jpg',
    'Republic Assault ship' => 'images/Republic Assault ship.jpg',
    'Solar Sailer' => 'images/Solar Sailer.jpg',
    'Trade Federation cruiser' => 'images/Trade Federation cruiser.jpg',
    'Theta-class T-2c shuttle' => 'images/Theta-class T-2c shuttle.jpg',
    'Republic attack cruiser' => 'images/Republic attack cruiser.jpg',
    'Naboo star skiff' => 'images/Naboo star skiff.jpg',
    'Jedi Interceptor' => 'images/Jedi Interceptor.jpg',
    'arc-170' => 'images/arc-170.jpg',
    'Banking clan frigte' => 'images/Banking clan frigte.jpg',
    'Belbullab-22 starfighter' => 'images/Belbullab-22 starfighter.jpg',
    'V-wing' => 'images/V-wing.jpg',
];

$sql = "UPDATE starships SET image = ? WHERE name = ?";
$stmt = $conn->prepare($sql);

foreach ($photos as $name => $image) {
    $stmt->bind_param("ss", $image, $name);
    $stmt->execute();
}
echo "Import complete!";

