
# ScolaGest

Application de gestion scolaire (étudiants, notes, bulletins).
Projet fil rouge du cours LIG524.

## Prérequis

- PHP 8.2 ou plus
- Composer
- Git

## Installation

```bash
git clone https://github.com/VOTRE-COMPTE/scolagest.git
cd scolagest
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

## Contribuer

- Branche principale : `main`
- Nouvelles fonctionnalités : `feature/nom-fonctionnalite`
- Corrections : `fix/description-courte`
- Messages de commit : verbe d'action + objet (ex. « Ajoute la validation des notes »)
- Ne jamais commiter de mot de passe, de clé ou de fichier `.env`