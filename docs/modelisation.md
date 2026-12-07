# Modélisation du projet Helpdesk

## 1. Objet Ticket

### Propriétés
- id : identifiant du ticket
- title : titre du ticket
- description : description du problème
- priority : priorité du ticket
- status : état du ticket

### Comportements
- display() : afficher les informations
- changeTitle() : modifier le titre
- changePriority() : modifier la priorité
- close() : fermer le ticket

## 2. Objet Utilisateur

### Propriétés
- id : identifiant de l'utilisateur
- nom : nom du collaborateur
- prenom : prénom du collaborateur
- email : adresse e-mail

### Comportements
- afficher() : afficher les informations
- modifierEmail() : modifier l'adresse e-mail