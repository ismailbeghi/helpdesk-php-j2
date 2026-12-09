# Relations entre les objets

| Situation | Relation | Justification |
|---|---|---|
| Ticket créé par un utilisateur | Association | L’utilisateur existe sans le ticket. |
| Ticket affecté à un technicien | Association facultative (0..1) | L’affectation peut être absente ou retirée. |
| Ticket avec plusieurs commentaires | Composition (métier) | Le ticket gère la collection ; un commentaire n’a pas de sens sans lui. |
| Technicien et utilisateur | Héritage (« est un ») | Un technicien est un utilisateur spécialisé. |
| Commentaire lié à un ticket | Partie d’un tout | Il porte l’identifiant de son ticket. |

```mermaid
classDiagram
    User <|-- Client
    User <|-- Technician
    Ticket --> "1" User : créateur
    Ticket --> "0..1" Technician : responsable
    Ticket *-- "0..*" Comment
    Comment --> "1" User : auteur
    NotifiableInterface <|.. Ticket
    NotifiableInterface <|.. Comment
```
