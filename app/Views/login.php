<?php require_once __DIR__ . '/partials/header.php'; ?>

<div class="container-box" style="max-width: 600px;">
    <h1 class="mb-4">Connexion</h1>

    <?php if (isset($_SESSION['flash'])): ?>
        <div class="alert alert-info">
            <?= $_SESSION['flash']; ?>
        </div>
        <?php unset($_SESSION['flash']); ?>
    <?php endif; ?>

    <form action="/login" method="POST">
        <div class="mb-3">
            <label class="form-label">Adresse e-mail</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Mot de passe</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Se connecter</button>
    </form>
   
</div>

<?php require_once __DIR__ . '/partials/footer.php'; ?>