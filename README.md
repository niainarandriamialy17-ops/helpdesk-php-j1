PROJET HELPDESK - TP 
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


3- Travail réalisé
Jour 1 – Bases de la programmation orientée objet

 Analyse et modélisation des objets métier.
 Création de la classe Ticket et de ses propriétés.
 Mise en place du constructeur et des méthodes métier.
 Encapsulation avec private et création des getters.
 Validation des données et gestion des exceptions.
 Réalisation d’un scénario complet de gestion de tickets.

Jour 2 – Programmation orientée objet avancée

 Création des classes User, Client, Technician, Ticket et Comment.
 Mise en pratique de l’héritage avec extends.
 Utilisation de protected et private.
 Redéfinition des méthodes et utilisation de parent::.
 Découverte des classes abstraites et des méthodes abstraites.
 Création et utilisation d’interfaces.
 Mise en pratique du polymorphisme et des relations entre objets..

Jour 3 – Architecture en couches et séparation des responsabilités**

Organisation du projet en plusieurs couches : Entities, Repositories, Services, Controllers et Exceptions.
Mise en place des namespaces et de l'autoloading PSR-4 avec Composer.
Création d'une interface de repository et d'un repository en mémoire.
Développement du TicketService pour appliquer les règles métier.
Création du TicketController pour gérer les actions sur les tickets.
Intégration des différentes couches dans `public/index.php`.
Vérification de la création, de la consultation et de la fermeture des tickets.

Jour 4 – Base de données MySQL, authentification et sécurité**

Création et configuration de la base de données MySQL.
Mise en place de la connexion à la base de données avec PDO.
Développement du TicketRepository avec les opérations CRUD : création, consultation, modification et suppression des tickets.
Intégration du repository MySQL dans le TicketService.
Mise en place de l'authentification des utilisateurs avec vérification des mots de passe hachés.
Gestion des sessions utilisateur et protection des pages privées.
Sécurisation des formulaires avec des jetons CSRF.
Protection contre les injections SQL avec les requêtes préparées.
Protection contre les attaques XSS avec htmlspecialchars().
Mise en place du contrôle des droits d'accès aux tickets.
Réalisation des tests de sécurité demandés dans le TP.
4-Exécution du projet

Pour exécuter le scénario principal :
php index.php

Pour exécuter les tests :
php tests/test-ticket.php

Pour exécuter l'application intégrée du Jour 3 :
php public/index.php

Pour générer l'autoloader Composer :
composer dump-autoload

5-Historique GitHub
Le projet est suivi avec Git et GitHub afin de conserver l'historique des modifications et de séparer le travail par journée.
main : branche principale.
j1 : travail du jour 1.
j2 : travail du jour 2.
j3 : travail du jour 3.
j4 : travail du jour 4.

7-Évolution du projet
Le projet évolue progressivement à travers plusieurs étapes :
Jour 1 : découverte de la POO et création des premières classes.
Jour 2 : héritage, interfaces, relations entre objets et polymorphisme.
Jour 3 : architecture en couches, repository en mémoire,
services, contrôleurs et intégration des différentes couches.
Jour 4 : intégration de MySQL, opérations CRUD,
authentification, gestion des sessions et sécurisation
de l'application.