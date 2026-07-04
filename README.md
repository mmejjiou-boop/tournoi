# Tournoi

Application Symfony pour la gestion d'un tournoi sportif : équipes, tournois, matchs, résultats, avec authentification et gestion des rôles. Les données sont exposées via une API REST JSON.

## Fonctionnalités
- Gestion des équipes (CRUD)
- Gestion des tournois (CRUD)
- Création de matchs avec règles métier
- Enregistrement des résultats
- Authentification et gestion des rôles (ADMIN / ORGANISATEUR)
- Gestion des utilisateurs (réservée à l'administrateur)

## Stack technique
- PHP 8.2
- Symfony 7.4
- Doctrine ORM
- Twig
- MAMP (MySQL)

## Prérequis
- PHP 8.2
- Composer
- MySQL (MAMP)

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

3. Configurer l'environnement : créer un fichier `.env.local` avec la connexion à la base MAMP :
```bash
DATABASE_URL="mysql://root:root@127.0.0.1:3306/tournoi?serverVersion=8.0&charset=utf8mb4"
```
4. Créer la base et exécuter les migrations :
```bash
   php bin/console doctrine:database:create
   php bin/console doctrine:migrations:migrate
```

5. Charger les fixtures :
```bash
   php bin/console doctrine:fixtures:load
```

## Lancement
```bash
symfony serve
```

## Identifiants de connexion

La connexion se fait par le **nom**. L'API est protégée par HTTP Basic.

| Rôle          | Nom          | Mot de passe |
|---------------|--------------|--------------|
| ADMIN         | Admin        | admin123     |
| ORGANISATEUR  | Organisateur | orga123      |

## Exemples d'appels API

Toutes les routes `/api` nécessitent une authentification (Basic Auth).

Lister les équipes :
```bash
curl.exe -u Organisateur:orga123 http://127.0.0.1:8000/api/equipes
```

Créer un match :
```bash
curl.exe -u Organisateur:orga123 -X POST http://127.0.0.1:8000/api/matchs -H "Content-Type: application/json" -d "{\"tournoiId\":1,\"equipe1Id\":3,\"equipe2Id\":5,\"dateHeure\":\"2025-12-01 15:00\"}"
```

Enregistrer un résultat :
```bash
curl.exe -u Organisateur:orga123 -X PUT http://127.0.0.1:8000/api/matchs/7/resultat -H "Content-Type: application/json" -d "{\"scoreEquipe1\":2,\"scoreEquipe2\":1}"
```

Supprimer une équipe (ADMIN uniquement) :
```bash
curl.exe -u Admin:admin123 -X DELETE http://127.0.0.1:8000/api/equipes/1
```

## Structure du projet
- src/Controller/Api : contrôleurs de l'API REST
- src/Entity : entités Doctrine
- src/Service : logique métier (MatchsManager)
- src/Form : formulaires Symfony
- src/Repository : repositories Doctrine
- templates/ : vues Twig
- src/DataFixtures : jeu de données de test

Voir `TODO.md` pour les améliorations envisagées.