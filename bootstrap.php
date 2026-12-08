<?php
declare(strict_types=1);

require_once __DIR__ . '/Contract/NotifiableInterface.php';
foreach (['User', 'Client', 'Technician', 'Comment', 'Ticket'] as $class) {
    require_once __DIR__ . "/Entity/$class.php";
}

function displayNotification(NotifiableInterface $item): void
{
    echo $item->getNotificationMessage() . PHP_EOL;
}