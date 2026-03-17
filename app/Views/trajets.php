<?php require_once __DIR__ . '/partials/header.php'; ?>

<div class="container-box">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0">Liste des trajets</h1>

        <?php if (($role ?? 'guest') !== 'guest'): ?>
            <a href="/" class="btn btn-primary">Créer un trajet</a>
        <?php endif; ?>
    </div>

    <?php if (isset($_SESSION['flash'])): ?>
        <div class="alert alert-success">
            <?= htmlspecialchars($_SESSION['flash']) ?>
        </div>
        <?php unset($_SESSION['flash']); ?>
    <?php endif; ?>

    <table class="table table-bordered table-hover align-middle">
        <thead>
            <tr>
                <th>Ville départ</th>
                <th>Ville arrivée</th>
                <th>Date départ</th>
                <th>Places</th>
                <th>Auteur</th>
                <?php if (($role ?? 'guest') !== 'guest'): ?>
                    <th>Actions</th>
                <?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($trajets as $trajet): ?>
                <?php
                    $canEdit = (($role ?? 'guest') === 'admin') || (
                        ($role ?? 'guest') === 'user' &&
                        isset($_SESSION['email']) &&
                        $_SESSION['email'] === $trajet['auteur_email']
                    );

                    $canDelete = (($role ?? 'guest') === 'admin') || (
                        ($role ?? 'guest') === 'user' &&
                        isset($_SESSION['email']) &&
                        $_SESSION['email'] === $trajet['auteur_email']
                    );
                ?>
                <tr>
                    <td><?= htmlspecialchars($trajet['ville_depart']) ?></td>
                    <td><?= htmlspecialchars($trajet['ville_arrivee']) ?></td>
                    <td><?= htmlspecialchars($trajet['date_depart']) ?></td>
                    <td><?= htmlspecialchars($trajet['places']) ?></td>
                    <td>
                        <span class="badge bg-secondary">
                            <?= htmlspecialchars($trajet['auteur_nom']) ?>
                        </span>
                    </td>

                    <?php if (($role ?? 'guest') !== 'guest'): ?>
                        <td>
                            <?php if ($canEdit): ?>
                                <a href="/trajets/edit?id=<?= $trajet['id'] ?>" class="btn btn-primary btn-sm me-1">
                                    Modifier
                                </a>
                            <?php endif; ?>

                            <?php if ($canDelete): ?>
                                <a href="/trajets/delete?id=<?= $trajet['id'] ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Supprimer ce trajet ?');">
                                    Supprimer
                                </a>
                            <?php endif; ?>
                        </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/partials/footer.php'; ?>