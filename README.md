# Signalements du campus — PHP POO

Application PHP orientée objet pour permettre aux étudiants de signaler un problème sur le campus avec une photo, puis de consulter uniquement leurs propres signalements.

## Fonctionnalités

- Inscription, connexion et déconnexion.
- Mots de passe stockés avec `password_hash()` et vérifiés avec `password_verify()`.
- Formulaire de signalement protégé par jeton CSRF.
- Upload JPEG/PNG de 2 Mo maximum, type MIME contrôlé avec `finfo`.
- Création d'une miniature avec GD.
- Envoi d'un e-mail HTML au service technique via Mailpit (SMTP).
- Liste personnelle des signalements avec miniatures.
- Requêtes PDO préparées, échappement HTML via `e()`, identifiant du membre issu exclusivement de la session.

## Prérequis

- PHP 8.1 ou supérieur
- Extensions PHP : `pdo_mysql`, `fileinfo`, `gd`, `mbstring`
- MySQL ou MariaDB
- Composer
- Mailpit (pour tester les e-mails)

## Installation

1. Importez l'export SQL `database/campus.sql` (ou le script équivalent `database/schema.sql`) :

   ```bash
   mysql -u root -p < database/schema.sql
   ```

2. Installez les dépendances :

   ```bash
   composer install
   ```

3. Copiez `.env.example` vers `.env`, puis adaptez les paramètres MySQL et SMTP :

   ```bash
   cp .env.example .env
   ```

4. Créez les dossiers d'upload si nécessaire et donnez les droits d'écriture au serveur web :

   ```bash
   mkdir -p public/uploads/originals public/uploads/thumbs
   chmod -R 775 public/uploads
   ```

5. Lancez Mailpit. Avec Docker :

   ```bash
   docker run --rm -p 1025:1025 -p 8025:8025 axllent/mailpit
   ```

   Interface de consultation : http://localhost:8025

6. Démarrez le serveur PHP depuis la racine du projet :

   ```bash
   php -S localhost:8000 -t public
   ```

7. Ouvrez http://localhost:8000.

## Comptes de test

Créez un compte depuis `inscription.php`. Aucun mot de passe de démonstration n'est préinstallé.

## Arborescence

```text
signalements-campus/
├── app/
│   ├── Core/       # Database, Env, helpers, CSRF
│   ├── Controllers/
│   ├── Models/
│   └── Services/   # Upload et e-mail
├── config/
├── database/
├── public/         # Seul dossier exposé par le serveur web
│   ├── assets/
│   └── uploads/
├── views/
├── .env.example
├── composer.json
└── README.md
```

## Sécurité et points importants

- En production, configurez le serveur web pour que **seul `public/` soit accessible**.
- Remplacez `APP_ENV=local` par `APP_ENV=production` et utilisez `APP_DEBUG=false`.
- Définissez une longue valeur aléatoire pour `APP_KEY` et ne partagez jamais `.env`.
- Les dossiers d'uploads contiennent un `.htaccess` qui désactive l'indexation et bloque l'accès aux scripts PHP sous Apache. Les fichiers sont renommés avec un identifiant aléatoire. Le type est déterminé par `finfo`, pas par le nom fourni par le navigateur.
- Les images sont servies depuis `public/uploads`. Pour un déploiement réel, il est préférable de stocker les originaux hors de la racine publique et de les servir via un contrôleur vérifiant l'autorisation.
- Mailpit est un outil de développement : configurez un SMTP réel pour la production.
- La création des miniatures nécessite l'extension GD.

## Parcours de test conseillé

1. Inscrivez un premier étudiant.
2. Connectez-vous et créez un signalement avec une image JPEG ou PNG inférieure à 2 Mo.
3. Vérifiez le message dans Mailpit (http://localhost:8025).
4. Consultez « Mes signalements ».
5. Inscrivez un second étudiant et vérifiez qu'il ne voit pas les signalements du premier.

## Bonus possibles

Le sujet propose notamment le changement de statut, l'export PDF, un filtre ou la suppression. Ces bonus ne sont pas inclus dans cette version de base.


## Préparer le rendu Git demandé

Le rendu à remettre contient :
- le dépôt Git du projet (tous les fichiers sources) ;
- `database/campus.sql` (export SQL de la base) ;
- ce fichier `README.md`.

Avant le dépôt :
1. Vérifiez que `.env` est bien ignoré par Git et ne le déposez jamais.
2. Ne déposez pas le dossier `vendor/` ni les photos de test dans `public/uploads/`.
3. Vérifiez que `database/campus.sql` est bien présent dans le dépôt.
4. Faites un dernier test : inscription, connexion, création d'un signalement avec photo, réception du mail dans Mailpit et consultation de « Mes signalements ».

Exemple de commandes Git, depuis le dossier du projet :

```bash
git init
git add .
git status
git commit -m "Projet Signalements du campus"
git branch -M main
git remote add origin URL_DE_VOTRE_DEPOT
git push -u origin main
```

Remplacez `URL_DE_VOTRE_DEPOT` par l'adresse du dépôt Git créé sur la plateforme demandée par votre enseignant. Si le dépôt existe déjà, ne refaites pas `git remote add origin` : utilisez simplement `git add .`, `git commit` puis `git push`.
