# Touche pas au klaxon

## Présentation

"Touche pas au klaxon" est une application web développée en PHP permettant de gérer des trajets de covoiturage au sein d’une entreprise.

L’application permet :

- la création de trajets
- l’affichage de la liste des trajets
- la modification d’un trajet
- la suppression d’un trajet
- la gestion de deux rôles : administrateur et employé

---

## Technologies utilisées

- PHP
- MySQL
- phpMyAdmin
- Bootstrap
- Buki Router
- Composer
- MAMP

---

## Structure du projet

    app
    ├── Models
    │   └── Trajet.php
    ├── Views
    │   ├── partials
    │   │   ├── header.php
    │   │   └── footer.php
    │   ├── home.php
    │   ├── trajets.php
    │   ├── login.php
    │   └── edit.php
    config
    ├── database.php
    public
    ├── index.php
    routes
    ├── web.php

---

## Fonctionnalités

### Visiteur
- consulter la liste des trajets
- accéder à la page de connexion

### Employé
- créer un trajet
- modifier ses propres trajets
- supprimer ses propres trajets

### Administrateur
- créer un trajet
- modifier tous les trajets
- supprimer tous les trajets

---

## Comptes de test

### Administrateur
- Email : `admin@klaxon.fr`
- Mot de passe : `admin123`

### Employé
- Email : `user@klaxon.fr`
- Mot de passe : `user123`

---

## Base de données

Base utilisée : `covoiturage`

Table principale : `trajets`

Champs utilisés :
- `id`
- `ville_depart`
- `ville_arrivee`
- `date_depart`
- `places`
- `auteur_email`
- `auteur_nom`

---

## Installation

1. Placer le projet dans le dossier `htdocs` de MAMP
2. Démarrer MAMP
3. Créer la base de données `covoiturage` dans phpMyAdmin
4. Vérifier les paramètres de connexion dans `config/database.php`
5. Lancer le serveur PHP local avec :

    /Applications/MAMP/bin/php/php8.4.17/bin/php -S localhost:8000 -t public

6. Ouvrir le navigateur à l’adresse :

    http://localhost:8000

---

## Auteur

Projet réalisé dans le cadre d’un devoir de formation en développement web.