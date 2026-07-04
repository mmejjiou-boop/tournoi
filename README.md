# Tournoi

Application Symfony pour la gestion d'un tournoi sportif avec gestion des équipes, des tournois, des matchs et de l'authentification des utilisateurs.

## Fonctionnalités

- Gestion des tournois
- Gestion des équipes
- Gestion des matchs
- Inscription et connexion utilisateur
- Interface d'administration via Symfony
- API pour la création et la consultation des matchs

## Stack technique

- PHP 8.2
- Symfony 7.4
- Doctrine ORM
- Twig
- PostgreSQL via Docker
- PHPUnit

## Prérequis

- PHP 8.2+
- Composer
- Docker Desktop (si vous souhaitez utiliser la base de données via Docker)
- Symfony CLI (optionnel mais recommandé)

## Installation

1. Cloner le projet :
   ```bash
   git clone <url-du-projet>
   cd tournoi
   ```

2. Installer les dépendances :
   ```bash
   composer install
   ```

3. Configurer l'environnement :
   ```bash
   cp .env .env.local
   ```

4. Démarrer la base de données :
   ```bash
   docker compose up -d database
   ```

5. Créer la base de données et exécuter les migrations :
   ```bash
   php bin/console doctrine:database:create
   php bin/console doctrine:migrations:migrate
   ```

6. Charger les fixtures si nécessaire :
   ```bash
   php bin/console doctrine:fixtures:load
   ```

## Lancement

Démarrer l'application localement :

```bash
symfony serve
```

Ou via PHP :

```bash
php -S 127.0.0.1:8000 -t public
```

## Tests

Exécuter les tests :

```bash
php bin/phpunit
```

## Structure du projet

- src/Controller : contrôleurs HTTP et API
- src/Entity : entités Doctrine
- src/Form : formulaires Symfony
- src/Repository : repositories Doctrine
- templates/ : vues Twig
- tests/ : tests PHPUnit

## Points d'entrée utiles

- Interface web : http://127.0.0.1:8000/
- API matchs : /api/matchs

## Notes

Ce projet est un exemple de gestion de tournoi avec une architecture Symfony standard et une base de données relationnelle.
