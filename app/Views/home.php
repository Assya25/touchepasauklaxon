<?php require_once __DIR__ . '/partials/header.php'; ?>

<div class="container-box">
    <h1 class="mb-4">Créer un trajet</h1>

    <?php if (isset($_SESSION['flash'])): ?>
        <div class="alert alert-success">
            <?= $_SESSION['flash']; ?>
        </div>
        <?php unset($_SESSION['flash']); ?>
    <?php endif; ?>

    <?php if (($role ?? 'guest') === 'guest'): ?>
        <div class="alert alert-warning">
            Vous devez être connecté pour proposer un trajet.
        </div>
        <a href="/login" class="btn btn-primary">Aller à la connexion</a>
    <?php else: ?>
        <form action="/trajets/store" method="POST">
            <div class="mb-3">
                <label class="form-label">Ville départ</label>
                <input type="text" name="ville_depart" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Ville arrivée</label>
                <input type="text" name="ville_arrivee" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Date départ</label>
                <input type="datetime-local" name="date_depart" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Places</label>
                <input type="number" name="places" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary">Créer trajet</button>
        </form>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/partials/footer.php'; ?>