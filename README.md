# SpaceHub

## Installation du projet

Installer les dépendances

```bash
composer install
```

Démarrer la base de données MySQL avec Docker

```bash
docker compose up
```

Créer le fichier .env.local et configurer la connexion à la base de données

```dotenv
DATABASE_URL="mysql://spacehub:spacehub@127.0.0.1:3306/spacehub?serverVersion=8.0.32&charset=utf8mb4"
```

Créer la base de données

```bash
php bin/console doctrine:database:drop --force
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
php bin/console doctrine:fixtures:load
```

Démarrer le serveur de développement

```bash
symfony server:start
```

Ouvrir le projet dans le navigateur : [http://localhost:8000](http://localhost:8000)

## Création du projet

Créer un nouveau projet Symfony

```bash
symfony new spacehub # --webapp pour une application web complète (Twig, Doctrine, etc.)
```

Installation de MakerBundle pour générer du code

```bash
composer req maker --dev
```

Installation de Twig pour le templating

```bash
composer req twig
```

Installation du Profiler

```bash
composer req profiler vardumper debug --dev
```

Installation de AssetMapper pour gérer les assets

```bash
composer req asset asset-mapper symfony/twig-pack
```

Installation de Doctrine pour la gestion de la base de données

```bash
composer req orm
```

Création de la base de données

```bash
php bin/console doctrine:database:create
```

Création des entités

```bash
php bin/console make:entity
php bin/console make:user # pour créer une entité User avec les champs email, roles et password
```

Création et exécution des migrations

```bash
php bin/console make:migration
php bin/console doctrine:migrations:migrate
```

Installation de Doctrine Fixtures pour charger des données de test

```bash
composer req orm-fixtures --dev
```

Création des fixtures

```bash
php bin/console make:fixtures
```

Installation de Doctrine Extension (pour gérer les slugs)

```bash
composer req gedmo/doctrine-extensions
```
