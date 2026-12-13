Activité 2 – Anomalies et corrections

1. Vérifications effectuées

| Vérification | Résultat observé | Statut |
|---|---|---|
| Soumission avec titre vide | Le formulaire demande de remplir le titre. | PASS |
| Priorité inconnue | Le Service vérifie les priorités autorisées. | PASS |
| Description trop courte | La création est refusée. | PASS |
| Statut inconnu | Le Service vérifie les statuts autorisés. | PASS |

2. Contrôles métier

Les validations suivantes sont présentes dans `TicketService` :

- Vérification du titre obligatoire.
- Vérification de la longueur minimale de la description.
- Vérification des priorités autorisées.
- Vérification de l'existence de l'utilisateur.
- Vérification du statut initial du ticket.
- Vérification des statuts autorisés lors d'une modification.

3. Corrections effectuées

Aucune correction de code supplémentaire n'a été nécessaire pour les contrôles vérifiés, car les validations correspondantes étaient déjà présentes.

