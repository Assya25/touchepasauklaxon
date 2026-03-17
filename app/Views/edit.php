<?php require_once __DIR__ . '/partials/header.php'; ?>

<div class="container-box">
    <h1 class="mb-4">Modifier un trajet</h1>

    <form action="/trajets/update" method="POST">
        <input type="hidden" name="id" value="<?= htmlspecialchars($trajet['id']) ?>">

        <div class="mb-3">
            <label class="form-label">Ville départ</label>
            <input type="text" name="ville_depart" class="form-control"
                   value="<?= htmlspecialchars($trajet['ville_depart']) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Ville arrivée</label>
            <input type="text" name="ville_arrivee" class="form-control"
                   value="<?= htmlspecialchars($trajet['ville_arrivee']) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Date départ</label>
            <input type="datetime-local" name="date_depart" class="form-control"
                   value="<?= date('Y-m-d\TH:i', strtotime($trajet['date_depart'])) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Places</label>
            <input type="number" name="places" class="form-control"
                   value="<?= htmlspecialchars($trajet['places']) ?>" required>
        </div>

        <button type="submit" class="btn btn-primary">Enregistrer</button>
        <a href="/trajets" class="btn btn-outline-secondary ms-2">Annuler</a>
    </form>
</div>

<?php require_once __DIR__ . '/partials/footer.php'; ?>