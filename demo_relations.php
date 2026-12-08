<?php
require __DIR__ . '/data.php';

$ticket->assignTo($technician);
$ticket->addComment($comment1);
$ticket->addComment($comment2);

echo "Ticket #{$ticket->getId()} : {$ticket->getTitle()} ({$ticket->getStatus()})\n";
echo "Description : {$ticket->getDescription()}\n";
echo "Créateur : {$ticket->getCreator()->getDisplayName()}\n";
echo "Technicien : " . ($ticket->getAssignedTechnician()?->getDisplayName() ?? 'aucun') . "\n";
foreach ($ticket->getComments() as $comment) {
    echo "- {$comment->getAuthor()->getName()} : {$comment->getContent()}\n";
}