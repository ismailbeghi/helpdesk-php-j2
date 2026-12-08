# Helpdesk – Gestion des tickets

Application PHP 8.4 en ligne de commande pour gérer des demandes informatiques, sans base de données.

## Exécution
    php examples/demo_relations.php
    php examples/demo_inheritance.php
    php examples/demo_polymorphism.php

## Tests
    php tests/TicketTest.php
    php tests/UserTest.php
    php tests/NotificationTest.php

## Fonctionnalités du Jour 2
Relations (créateur, technicien, commentaires), héritage (User, Client, Technician), interface NotifiableInterface et polymorphisme.

## Choix de conception
- `assignTo()` n’accepte qu’un `Technician`.
- Un ticket refuse le commentaire d’un autre ticket.
- Les tests utilisent `check()` car `assert` peut être désactivé.
