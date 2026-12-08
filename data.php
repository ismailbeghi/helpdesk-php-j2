<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/bootstrap.php';

$client = new Client(1, 'Alice Martin', 'alice@example.com');
$technician = new Technician(2, 'Karim Dupont', 'karim@example.com', 'Réseau');
$ticket = new Ticket(12, 'Connexion impossible', 'Plus de réseau sur mon PC.', $client);
$comment1 = new Comment(12, $client, 'Le problème a commencé ce matin.');
$comment2 = new Comment(12, $technician, 'Je vérifie le câble et la configuration.');