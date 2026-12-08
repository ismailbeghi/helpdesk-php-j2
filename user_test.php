<?php
require __DIR__ . '/helper.php';

check((new ReflectionClass(User::class))->isAbstract(), 'User est abstraite');
check($client instanceof User && $technician instanceof User, 'héritage');
check($client->getName() === 'Alice Martin' && $client->getEmail() === 'alice@example.com', 'infos client');
check($technician->getName() === 'Karim Dupont' && $technician->getEmail() === 'karim@example.com', 'infos technicien');
check($client->getRole() === 'Client', 'rôle client');
check($technician->getRole() === 'Technicien', 'rôle technicien');
check($technician->getSpeciality() === 'Réseau', 'spécialité');