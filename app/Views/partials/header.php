<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Touche pas au klaxon</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --cef-light: #f1f8fc;
            --cef-primary: #0074c7;
            --cef-darkblue: #00497c;
            --cef-dark: #384050;
            --cef-red: #cd2c2e;
            --cef-green: #82b864;
        }

        body {
            background-color: var(--cef-light);
            color: var(--cef-dark);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        main {
            flex: 1;
        }

        .navbar-custom {
            background-color: var(--cef-darkblue);
        }

        .navbar-custom .navbar-brand,
        .navbar-custom .nav-link,
        .navbar-custom .btn {
            color: white !important;
        }

        .navbar-custom .btn-outline-light:hover {
            color: var(--cef-darkblue) !important;
        }

        h1, h2, h3 {
            color: var(--cef-darkblue);
        }

        .btn-primary {
            background-color: var(--cef-primary);
            border-color: var(--cef-primary);
        }

        .btn-primary:hover {
            background-color: var(--cef-darkblue);
            border-color: var(--cef-darkblue);
        }

        .btn-danger {
            background-color: var(--cef-red);
            border-color: var(--cef-red);
        }

        .btn-danger:hover {
            background-color: #a52224;
            border-color: #a52224;
        }

        .container-box {
            max-width: 900px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        }

        .table thead {
            background-color: var(--cef-darkblue);
            color: white;
        }

        .alert-success {
            background-color: var(--cef-green);
            color: white;
            border: none;
        }

        .footer-custom {
            background-color: var(--cef-dark);
            color: white;
            padding: 15px 0;
            margin-top: 40px;
        }

        .role-badge {
            background-color: white;
            color: var(--cef-darkblue);
            border-radius: 999px;
            padding: 6px 12px;
            font-size: 0.85rem;
            font-weight: 600;
            margin-right: 10px;
        }
    </style>
</head>
<body>

<?php $role = $_SESSION['role'] ?? 'guest'; ?>

<nav class="navbar navbar-expand-lg navbar-custom">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">Touche pas au klaxon</a>

        <div class="ms-auto d-flex align-items-center gap-2">
            <span class="role-badge">
                <?php
                    if ($role === 'admin') {
                        echo 'Administrateur';
                    } elseif ($role === 'user') {
                        echo 'Utilisateur';
                    } else {
                        echo 'Visiteur';
                    }
                ?>
            </span>

            <a href="/trajets" class="btn btn-outline-light">Trajets</a>

            <?php if ($role === 'guest'): ?>
                <a href="/login" class="btn btn-outline-light">Connexion</a>
            <?php else: ?>
                <a href="/" class="btn btn-outline-light">Créer un trajet</a>
                <a href="/logout" class="btn btn-outline-light">Déconnexion</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<main>