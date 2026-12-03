# Montval - Suivi des remontées mécaniques

Mini-projet Laravel (BTS SIO SLAM 2026-2027).
Application de gestion des projets de travaux et de leurs remontées mécaniques.

## Prérequis

- PHP 8.2 ou plus
- Composer

## Installation

```bash
git clone https://github.com/allancourtial-cmyk/montval-laravel.git
cd montval-laravel
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```

Sous Windows (PowerShell), pour copier le `.env` : `copy .env.example .env`.
Pour créer la base : `New-Item database/database.sqlite`.

Ouvrir ensuite http://127.0.0.1:8000

## Commande Artisan

```bash
php artisan remontee:capacite ABS3
php artisan remontee:capacite ABS3 --heures=10
```

## Fonctionnalités

- Liste, détail et ajout de projets
- Capacité journalière de chaque remontée (`Remontee::capaciteJournaliere`)
- Suppression d'un projet impossible s'il contient des remontées

## Connexion

Toutes les pages sont protégées par authentification.
Compte de test : `admin@montval.fr` / `password`
