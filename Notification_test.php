<?php
require __DIR__ . '/helper.php';

foreach ([$ticket, $comment1] as $item) {
    check($item instanceof NotifiableInterface, get_class($item) . ' implémente l’interface');
    check(str_contains($item->getNotificationMessage(), '#12'), 'message avec identifiant');
    displayNotification($item);
}