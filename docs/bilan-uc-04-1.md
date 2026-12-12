Bilan UC-04.1 – Conception de la base de données

Objectif
Créer une base de données MySQL pour enregistrer les utilisateurs et leurs tickets dans le projet Helpdesk.

Tables créées
- `users` : contient les informations des utilisateurs.
- `tickets` : contient les informations des tickets.

Relations et contraintes
- Chaque table possède une clé primaire.
- La colonne `tickets.user_id` est une clé étrangère liée à `users.id`.
- L'adresse email est unique pour chaque utilisateur.
- La clé étrangère empêche de créer un ticket avec un utilisateur inexistant.

Tests réalisés
- Insertion d'un utilisateur : réussie.
- Insertion d'un ticket valide : réussie.
- Insertion d'un ticket avec un utilisateur inexistant : refusée.
- Insertion d'un email déjà utilisé : refusée.

Fichier SQL
Le fichier de création de la base de données est disponible dans `database/schema.sql`.