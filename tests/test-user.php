
<?php

require_once __DIR__ . '/../src/User.php';
require_once __DIR__ . '/../src/Client.php';
require_once __DIR__ . '/../src/Technician.php';

$client = new Client(
    1,
    "Alice Martin",
    "alice@example.com"
);

$technician = new Technician(
    2,
    "Karim Dupont",
    "karim@example.com",
    "Réseau"
);

assert($client->getId() === 1);
assert($client->getName() === "Alice Martin");
assert($client->getEmail() === "alice@example.com");

assert($technician->getId() === 2);
assert($technician->getName() === "Karim Dupont");
assert($technician->getEmail() === "karim@example.com");

assert($client->getRole() === "Client");
assert($technician->getRole() === "Technicien");

assert($technician->getSpeciality() === "Réseau");

assert($client instanceof User);
assert($technician instanceof User);

echo $client->getDisplayName() . " - " . $client->getRole() . PHP_EOL;
echo $technician->getDisplayName() . " - " . $technician->getRole() . PHP_EOL;

echo "Tests terminés.";
