# Bilan Jour 2

1. **Pourquoi un ticket ne doit-il pas hériter de User ?** Un ticket n’est pas un utilisateur : il est lié à un utilisateur, c’est une association.
2. **Intérêt de rendre User abstraite ?** Elle regroupe le code commun et empêche de créer un utilisateur sans type précis.
3. **Classe abstraite ou interface ?** Une classe abstraite peut contenir des propriétés et du code, et on n’en hérite que d’une. Une interface définit un contrat, et une classe peut en implémenter plusieurs.
4. **Pourquoi une interface pour les notifications ?** Des classes sans lien de parenté (Ticket, Comment) peuvent être notifiées de la même façon.
5. **Intérêt du polymorphisme ?** On ajoute une nouvelle classe sans modifier le code qui utilise le contrat.
6. **Pourquoi dépendre d’une interface ?** On peut remplacer l’implémentation ou la simuler dans un test sans changer le service.
7. **Quand préférer une relation à l’héritage ?** Quand on dit « possède » ou « utilise » plutôt que « est un ».
