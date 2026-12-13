 Revue de sécurité – Jour 5

 1. Vérifications du code

| Point vérifié | Résultat | Observation |
|---|---|---|
| Requêtes SQL préparées | PASS | `PDO::prepare()` est utilisé dans le repository utilisateur. |
| Échappement HTML | PASS | `htmlspecialchars()` est utilisé dans les pages publiques. |
| Validation des champs | PASS | Le service vérifie le titre et la longueur de la description. |
| Validation des priorités et statuts | PASS | Le service utilise une liste de valeurs autorisées. |
| Gestion des erreurs SQL | PASS | Les erreurs techniques sont enregistrées avec `error_log()`. |
| Identifiants MySQL | PASS | Les paramètres sont récupérés avec `getenv()`. |
| Authentification | PASS | `password_verify()` est utilisé pour vérifier les mots de passe. |
| Protection CSRF | PASS | Un jeton CSRF est généré et intégré aux formulaires. |

 2. Tests réalisés

| Test | Résultat | Observation |
|---|---|---|
| Apostrophe dans un titre | PASS | Le ticket a été créé. |
| Balises HTML dans un titre | PASS | Le texte a été enregistré sans exécution JavaScript constatée. |
| Accès sans authentification | PASS | La page redirige vers la connexion en navigation privée. |
| Identifiants de connexion à la base | PASS | Aucun mot de passe personnel n'est écrit directement dans `Database.php`. |

3. Bilan

Les principales protections de sécurité sont présentes dans l'application : requêtes préparées, échappement HTML, validation des données, authentification et protection CSRF.