Recette fonctionnelle – Helpdesk

REC-01 – Ouverture de l'application
- Résultat observé : L'application démarre et la page d'accueil est accessible.
- Statut : PASS
- Preuve : Capture REC-01.

REC-02 – Affichage de la liste
- Résultat observé : La liste des tickets s'affiche.
- Statut : PASS
- Preuve : Capture REC-02.

REC-03 – Création valide
- Résultat observé : Un ticket est créé avec succès depuis l'interface.
- Statut : PASS
- Preuve : identifiant du ticket créé.
- Test : ID = 54

REC-04 – Création invalide
- Résultat observé : À renseigner après vérification du comportement du formulaire.
- Statut : À TESTER
- Preuve : À compléter.

REC-05 – Détail d'un ticket
- Résultat observé : Les informations du ticket 58 sont correctement affichées.
- Statut : PASS
- Preuve : Capture REC-05.

REC-06 – Identifiant inexistant
- Résultat observé : Pour l'identifiant 999999, le message « Ticket introuvable. » apparaît sans erreur technique.
- Statut : PASS
- Preuve : Capture REC-06.

REC-07 – Changement de statut
- Résultat observé : Aucune fonctionnalité de modification du statut n'est disponible dans l'interface.
- Statut : N/A
- Preuve : Non applicable.

REC-08 – Accès non autorisé
- Résultat observé : En navigation privée, l'accès direct à index.php redirige vers login.php.
- Statut : PASS
- Preuve : Capture REC-08.

Limites connues

- La modification du statut des tickets n'est pas disponible dans l'interface.