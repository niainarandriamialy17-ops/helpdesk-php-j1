PROJET HELPDESK - TP jour 1
NOM : RANDRIAMIALINIAINA
PRENOM : Tomefy
CAMPUS : MONTPELLIER

1-Présentation du projet
Le projet Helpdesk consiste à développer une première version d'une application interne de gestion des incidents informatiques.
L'objectif est de permettre au service informatique de gérer les demandes des collaborateurs àtravers des tickets informatiques.

2-Tecnhologies utlisées 
PHP 8.4
Vs Code
Powershell
GitHub

3-Structure du projet
helpdesk/
│
├── index.php
├── README.md
│
├── src/
│   └── Ticket.php
│
├── tests/
│   └── test-ticket.php
│
└── docs/
    └── modelisation.md
    └── bilan-j1.md

4- Travail réalisé
Activité 1 – Analyse et modélisation
Identification des objets métier du projet :
Ticket
Utilisateur
Définition de leurs propriétés et de leurs comportements.

Activité 2 – Création de la classe Ticket
Création de la classe Ticket.
Déclaration des propriétés typées.
Mise en place du constructeur.
Création d'objets Ticket.

Activité 3 – Ajout des méthodes métier
display() : afficher les informations du ticket.
changeTitle() : modifier le titre.
changePriority() : modifier la priorité.
close() : fermer le ticket.

Activité 4 – Encapsulation et validation
Protection des propriétés avec private.
Création des getters.
Refus des titres vides.
Contrôle des priorités autorisées.
Utilisation de InvalidArgumentException.
Vérification de l'accès aux propriétés privées.

Activité 5 – Scénario Helpdesk complet
Création de trois tickets différents :
Ordinateur ne démarre plus.
Problème de connexion Wi-Fi.
Accès à la messagerie impossible.

Réalisation des opérations suivantes :
Affichage des tickets.
Modification de la priorité du premier ticket.
Modification du titre du deuxième ticket.
Fermeture du troisième ticket.
Affichage de l'état final des tickets.

5-Exécution du projet
Pour exécuter le scénario principal :
php index.php

Pour exécuter les tests :
php tests/test-ticket.php

6-Division de GitHub
- Initialisation du projet Helpdesk
- Ajout de la madelisation :
modelisation.md
Ticket.php 
test-ticket.php 
- Implementation des methodes de gestion des tickets
- Encapsulation des tickets
- scénario Helpdesk
- README

