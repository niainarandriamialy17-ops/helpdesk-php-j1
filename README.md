PROJET HELPDESK - TP

NOM : RANDRIAMIALINIAINA
PRÉNOM : Tomefy
CAMPUS : MONTPELLIER

1. Présentation du projet

Le projet Helpdesk consiste à développer une première version d'une application interne de gestion des incidents informatiques.

L'objectif est de permettre au service informatique de gérer les demandes des collaborateurs à travers des tickets informatiques.

2. Technologies utilisées

- PHP 8.4
- MySQL
- PDO
- HTML / CSS
- Bootstrap 5
- Composer
- Visual Studio Code
- PowerShell
- Git et GitHub

3. Travail réalisé

Jour 1 : Programmation orientée objet

- Création de la classe Ticket.
- Définition des propriétés privées.
- Utilisation des getters et setters.
- Validation des données.
- Gestion des priorités et des statuts.
- Création de tests.

Jour 2 : Gestion des utilisateurs et relations

- Création de la classe User.
- Création des classes Client et Technician.
- Utilisation de l'héritage.
- Création de la classe Comment.
- Utilisation d'une interface NotifiableInterface.
- Gestion des relations entre les utilisateurs, les tickets et les commentaires.

Jour 3 : Architecture en couches

- Organisation du projet en plusieurs dossiers.
- Utilisation des namespaces.
- Mise en place de l'autoloading avec Composer.
- Création des repositories.
- Création des services.
- Création des contrôleurs.
- Utilisation d'un repository en mémoire.

Jour 4 : Base de données et CRUD

- Connexion à MySQL avec PDO.
- Création de la base de données.
- Création des tables users et tickets.
- Utilisation des clés primaires et étrangères.
- Mise en place des requêtes préparées.
- Création des fonctionnalités CRUD.
- Gestion de l'authentification et des sessions.

Jour 5 : Tests, sécurité et interface

- Réalisation des tests fonctionnels.
- Vérification des règles métier.
- Protection contre les injections SQL.
- Protection CSRF.
- Utilisation de htmlspecialchars() contre les failles XSS.
- Vérification des accès aux tickets.
- Amélioration de l'interface avec Bootstrap 5.
- Ajout des badges pour les priorités et les statuts.
- Amélioration de l'affichage responsive.
- Rédaction de la documentation et du rapport de recette.

4. Exécution du projet

4.1 Prérequis

- PHP 8.4 ou supérieur.
- MySQL.
- Composer.
- Extensions PHP PDO et PDO MySQL.

4.2 Installation

Cloner le dépôt GitHub :

```bash
git clone https://github.com/niainarandriamialy17-ops/helpdesk-php-j1.git
```

Accéder au dossier du projet :

```bash
cd helpdesk-php-j1
```

Installer les dépendances :

```bash
composer install
```

Générer l'autoload :

```bash
composer dump-autoload
```

4.3 Initialisation de la base de données

Importer le fichier :

`database/schema.sql`

Ce fichier permet de créer la base de données helpdesk ainsi que les tables nécessaires au fonctionnement du projet.

L'importation peut être effectuée avec phpMyAdmin ou un client MySQL.

4.4 Configuration de la connexion

Le fichier `.env.example` contient un exemple des paramètres de connexion :

```text
DB_HOST=127.0.0.1
DB_PORT=3306
DB_NAME=helpdesk
DB_USER=your_database_user
DB_PASSWORD=your_database_password
```

Les valeurs doivent être adaptées à l'environnement local.

Le projet utilise `getenv()` pour récupérer les variables d'environnement. Le fichier `.env` n'est pas chargé automatiquement.

Exemple de configuration sous PowerShell :

```powershell
$env:DB_HOST="127.0.0.1"
$env:DB_PORT="3306"
$env:DB_NAME="helpdesk"
$env:DB_USER="root"
$env:DB_PASSWORD="votre_mot_de_passe"
```

4.5 Lancement du serveur

Depuis la racine du projet :

```powershell
php -S localhost:8000 -t public
```

Ouvrir ensuite le navigateur à l'adresse :

`http://localhost:8000`

4.6 Authentification

L'application dispose d'une page de connexion.

La page d'inscription n'est pas encore implémentée. Un utilisateur doit donc être présent dans la table `users`, avec un mot de passe enregistré sous forme de hash sécurisé.

5. Tests

Les fichiers de tests se trouvent dans le dossier `tests/`.

Les tests disponibles sont :

- `test-ticket.php` : tests de la classe Ticket.
- `test-user.php` : tests de la classe User.
- `test-relations.php` : tests des relations entre les entités.
- `test-database.php` : vérification de la connexion à la base de données.
- `test-auth-service.php` : vérification du service d'authentification.
- `test-ticket-repository.php` : tests du repository des tickets.
- `test-ticket-service.php` : tests du service des tickets.

Exemple d'exécution :

```powershell
php tests/test-ticket-service.php
```

Les tests nécessitant une connexion à MySQL doivent être exécutés avec une base de données correctement configurée.

Le test d'authentification nécessite notamment un utilisateur de test correspondant aux identifiants présents dans le fichier `test-auth-service.php`.

6. Organisation du projet

```text
helpdesk-php-j1/
│
├── database/
│   └── schema.sql
│
├── docs/
│   ├── preuve-interface/
│   ├── preuve-recette/
│   ├── anomalies-j5.md
│   ├── recette-j5.md
│   └── revue-securite-j5.md
│
├── public/
│   ├── index.php
│   ├── login.php
│   ├── logout.php
│   └── ticket.php
│
├── src/
│   ├── Controllers/
│   ├── Database/
│   ├── Entities/
│   ├── Exceptions/
│   ├── Repositories/
│   └── Services/
│
├── tests/
│   ├── test-auth-service.php
│   ├── test-database.php
│   ├── test-relations.php
│   ├── test-ticket-repository.php
│   ├── test-ticket-service.php
│   ├── test-ticket.php
│   └── test-user.php
│
├── examples/
├── composer.json
├── .env.example
├── .gitignore
└── README.md
```

7. Historique GitHub

Le projet a été développé progressivement à travers plusieurs branches :

- `main` : branche principale.
- `j1` : travaux du jour 1.
- `j2` : travaux du jour 2.
- `j3` : travaux du jour 3.
- `j4` : travaux du jour 4.
- `j5` : travaux du jour 5.


8. Dépôt GitHub

Lien du dépôt :

https://github.com/niainarandriamialy17-ops/helpdesk-php-j1