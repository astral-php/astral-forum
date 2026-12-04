# Astral Forum

Forum **create-project** (astral-core **^2.2** + **Nova Design ^1.2**, palette maroon-light, canvas pale) : forums, sujets, posts, FAQ modérée.

[![PHP](https://img.shields.io/badge/PHP-8.3%2B-777BB4?logo=php&logoColor=white)](https://www.php.net)
[![Version](https://img.shields.io/badge/version-1.2.0-blue)](./CHANGELOG.md)
[![License: MIT](https://img.shields.io/badge/License-MIT-green.svg)](./LICENSE)
[![Tests](https://img.shields.io/badge/tests-PHPUnit-9933CC)](./phpunit.xml)

| | |
|---|---|
| **UI** | **100 % Nova Design** · palette **maroon-light** · canvas **pale** · `composer nova:publish` |
| **URL locale** | [http://astral-forum.local/](http://astral-forum.local/) |
| **Roadmap** | [ROADMAP.md](./ROADMAP.md) |

## Prérequis

- PHP ^8.3
- Composer
- Laragon (vhost `astral-forum.local` → `public/`) recommandé

## Installation

```bash
composer create-project astral-php/astral-forum:^1.2 mon-forum
cd mon-forum
cp .env.example .env
composer nova:publish
php bin/console migrate
```

Ouvrir **http://astral-forum.local/** (ou configurer le vhost) → `/register` (premier compte = admin).  
Puis **Administration** → wizard communauté (nom, accroche, description du Forum général).

Docs : [docs/INSTALL.md](./docs/INSTALL.md) · [docs/FAQ.md](./docs/FAQ.md) · [docs/MARKDOWN.md](./docs/MARKDOWN.md).

## Fonctionnalités 1.2.0

- Messages et FAQ en **Markdown** (assaini) · aide `/help/markdown`
- Seed démo : `php bin/seed-demo-users.php` puis `php bin/seed-demo-content.php`
- Setup identité communauté (1re visite admin)
- UI **Nova Design** + canvas pale + composition `forum.css`
- Forum général seedé à la migration
- Lecture publique, création sujet + réponse (membres)
- Recherche, compteurs réponses/vues, cache liste forums
- Abonnements + e-mail sync sur réponse
- FAQ modèle rédacteur (publier / complément / refus) + lecture seule une fois publiée
- Remember-me · anonymisation compte
- Édition / soft-delete ; throttle auth-extra
- Rôles : Admin · Modérateur · User · Guest
- Modération : verrouiller / épingler / masquer (admin + modérateur)
- CI GitHub Actions + docs install / FAQ / Markdown

Comptes démo locaux (après migrate) :

```bash
php bin/seed-demo-users.php
php bin/seed-demo-content.php
```

| Rôle | E-mail | Mot de passe |
|------|--------|--------------|
| Admin | `demo-admin@astral-forum.local` | `DemoForum-2026!` |
| Modérateur | `demo-moderator@astral-forum.local` | `DemoForum-2026!` |
| User | `demo-user@astral-forum.local` | `DemoForum-2026!` |

### Dépendances clés

- `astral-php/astral-core:^2.2`
- `astral-php/astral-nova-design:^1.2`
- `astral-php/astral-cache:^0.2`
- `astral-php/astral-form:^0.1.2`
- `astral-php/astral-auth-extra:^0.2`
- `league/commonmark:^2.10`

`composer serve` (127.0.0.1:8083) = secours hors Laragon.

## Tests

```bash
composer test
composer qa   # serveur Laragon requis
```

CSRF : champ `_token`.

## Liens

- Packagist : [astral-php/astral-forum](https://packagist.org/packages/astral-php/astral-forum)
- GitHub : [astral-php/astral-forum](https://github.com/astral-php/astral-forum)
