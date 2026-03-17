<?php

use Buki\Router\Router;

$router = new Router();

$router->get('/', function () {
    require_once __DIR__ . '/../app/Views/home.php';
});

$router->get('/login', function () {
    require_once __DIR__ . '/../app/Views/login.php';
});

$router->post('/login', function () {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($email === 'admin@klaxon.fr' && $password === 'admin123') {
        $_SESSION['role'] = 'admin';
        $_SESSION['email'] = 'admin@klaxon.fr';
        $_SESSION['name'] = 'Administrateur';
        $_SESSION['flash'] = 'Connexion administrateur réussie';
        header('Location: /');
        exit;
    }

    if ($email === 'user@klaxon.fr' && $password === 'user123') {
        $_SESSION['role'] = 'user';
        $_SESSION['email'] = 'user@klaxon.fr';
        $_SESSION['name'] = 'Employé';
        $_SESSION['flash'] = 'Connexion utilisateur réussie';
        header('Location: /');
        exit;
    }

    $_SESSION['flash'] = 'Identifiants invalides';
    header('Location: /login');
    exit;
});

$router->get('/logout', function () {
    session_unset();
    $_SESSION['flash'] = 'Déconnexion réussie';
    header('Location: /');
    exit;
});

$router->get('/trajets', function () {
    require_once __DIR__ . '/../app/Models/Trajet.php';

    $trajets = Trajet::all();
    $role = $_SESSION['role'] ?? 'guest';

    require_once __DIR__ . '/../app/Views/trajets.php';
});

$router->post('/trajets/store', function () {
    if (!isset($_SESSION['role']) || $_SESSION['role'] === 'guest') {
        $_SESSION['flash'] = 'Vous devez être connecté pour créer un trajet';
        header('Location: /login');
        exit;
    }

    require_once __DIR__ . '/../config/database.php';

    $pdo = getPDO();

    $stmt = $pdo->prepare("
        INSERT INTO trajets (ville_depart, ville_arrivee, date_depart, places, auteur_email, auteur_nom)
        VALUES (?, ?, ?, ?, ?, ?)
    ");

    $stmt->execute([
        $_POST['ville_depart'],
        $_POST['ville_arrivee'],
        $_POST['date_depart'],
        $_POST['places'],
        $_SESSION['email'],
        $_SESSION['name']
    ]);

    $_SESSION['flash'] = 'Trajet ajouté avec succès';
    header('Location: /trajets');
    exit;
});

$router->get('/trajets/edit', function () {
    if (!isset($_SESSION['role'])) {
        $_SESSION['flash'] = 'Accès refusé';
        header('Location: /login');
        exit;
    }

    $id = $_GET['id'] ?? null;

    if (!$id) {
        $_SESSION['flash'] = 'Trajet introuvable';
        header('Location: /trajets');
        exit;
    }

    require_once __DIR__ . '/../app/Models/Trajet.php';

    $trajet = Trajet::find($id);

    if (!$trajet) {
        $_SESSION['flash'] = 'Trajet introuvable';
        header('Location: /trajets');
        exit;
    }

    $isAdmin = ($_SESSION['role'] === 'admin');
    $isAuthor = isset($_SESSION['email']) && $_SESSION['email'] === $trajet['auteur_email'];

    if (!$isAdmin && !$isAuthor) {
        $_SESSION['flash'] = 'Accès refusé';
        header('Location: /trajets');
        exit;
    }

    require_once __DIR__ . '/../app/Views/edit.php';
});

$router->post('/trajets/update', function () {
    if (!isset($_SESSION['role'])) {
        $_SESSION['flash'] = 'Accès refusé';
        header('Location: /login');
        exit;
    }

    require_once __DIR__ . '/../app/Models/Trajet.php';

    $id = $_POST['id'] ?? null;
    $trajet = Trajet::find($id);

    if (!$trajet) {
        $_SESSION['flash'] = 'Trajet introuvable';
        header('Location: /trajets');
        exit;
    }

    $isAdmin = ($_SESSION['role'] === 'admin');
    $isAuthor = isset($_SESSION['email']) && $_SESSION['email'] === $trajet['auteur_email'];

    if (!$isAdmin && !$isAuthor) {
        $_SESSION['flash'] = 'Accès refusé';
        header('Location: /trajets');
        exit;
    }

    Trajet::update(
        $id,
        $_POST['ville_depart'],
        $_POST['ville_arrivee'],
        $_POST['date_depart'],
        $_POST['places']
    );

    $_SESSION['flash'] = 'Trajet modifié avec succès';
    header('Location: /trajets');
    exit;
});

$router->get('/trajets/delete', function () {
    if (!isset($_SESSION['role'])) {
        $_SESSION['flash'] = 'Accès refusé';
        header('Location: /login');
        exit;
    }

    $id = $_GET['id'] ?? null;

    if (!$id) {
        $_SESSION['flash'] = 'Trajet introuvable';
        header('Location: /trajets');
        exit;
    }

    require_once __DIR__ . '/../app/Models/Trajet.php';

    $trajet = Trajet::find($id);

    if (!$trajet) {
        $_SESSION['flash'] = 'Trajet introuvable';
        header('Location: /trajets');
        exit;
    }

    $isAdmin = ($_SESSION['role'] === 'admin');
    $isAuthor = isset($_SESSION['email']) && $_SESSION['email'] === $trajet['auteur_email'];

    if (!$isAdmin && !$isAuthor) {
        $_SESSION['flash'] = 'Accès refusé';
        header('Location: /trajets');
        exit;
    }

    Trajet::delete($id);

    $_SESSION['flash'] = 'Trajet supprimé avec succès';
    header('Location: /trajets');
    exit;
});

$router->run();