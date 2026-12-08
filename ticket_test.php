<?php
require __DIR__ . '/helper.php';

check($ticket->getCreator() === $client, 'créateur');
check($ticket->getAssignedTechnician() === null, 'sans affectation');
$ticket->assignTo($technician);
check($ticket->getAssignedTechnician() === $technician, 'affectation');
$ticket->unassign();
check($ticket->getAssignedTechnician() === null, 'désaffectation');
$ticket->addComment($comment1);
$ticket->addComment($comment2);
check(count($ticket->getComments()) === 2, 'deux commentaires');
check($ticket->getComments() === [$comment1, $comment2], 'bons commentaires');