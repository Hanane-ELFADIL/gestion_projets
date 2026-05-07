<!DOCTYPE html>
<html>
<head>
    <title>Affecter un Utilisateur</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="assignment-container">
    <h1>Affecter un utilisateur à un projet</h1>
    
    <div class="assignment-card">
        <form method="POST" action="index.php?action=assignUser">
            <div class="form-group">
                <label>Projet sélectionné</label>
                <div class="selection-display">
                    <i class="fas fa-project-diagram"></i>
                    <select name="id_projet" required>
                <?php foreach ($projets as $projet): ?>
                <option value="<?= $projet['id'] ?>"><?= htmlspecialchars($projet['titre']) ?></option>
                <?php endforeach; ?>
            </select>
                </div>
            </div>

            <div class="form-group">
                <label>Utilisateur sélectionné</label>
                <div class="selection-display">
                    <i class="fas fa-user"></i>
                    <select name="id_utilisateur" required>
                <?php foreach ($utilisateurs as $utilisateur): ?>
                <option value="<?= $utilisateur['id'] ?>"><?= htmlspecialchars($utilisateur['nom'] . ' ' . $utilisateur['prenom']) ?></option>
                <?php endforeach; ?>
            </select>
                </div>
            </div>

            <div class="confirmation-message">
                <i class="fas fa-check-circle"></i>
                <p>Sélection validée - Prêt pour l'affectation</p>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-confirm">
                    <i class="fas fa-link"></i> Affecter
                </button>
                <a href="index.php?action=listProjets" class="btn btn-cancel">
                    <i class="fas fa-arrow-left"></i> Retour à la liste
                </a>
            </div>
        </form>
    </div>
</div>
</body>
</html>