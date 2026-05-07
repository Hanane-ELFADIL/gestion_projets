<!DOCTYPE html>
<html>
<head>
    <title>Ajouter un Projet</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="form-container">
    <h2>Ajouter un nouveau projet</h2>
    <form method="POST" action="index.php?action=addProjet" class="project-form">
        <div class="form-group">
            <label for="titre">Titre du projet</label>
            <input type="text" id="titre" name="titre" required>
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="4" required></textarea>
        </div>

        <div class="date-group">
            <div class="form-group">
                <label for="date_debut">Date début:</label>
                <input type="date" id="date_debut" name="date_debut" required>
            </div>

            <div class="form-group">
                <label for="date_fin">Date fin:</label>
                <input type="date" id="date_fin" name="date_fin" required>
            </div>
        </div>

        <div class="form-group">
            <label for="statut">Statut:</label>
            <select id="statut" name="statut" required>
                <option value="en cours" selected>En cours</option>
                <option value="terminé">Terminé</option>
                <option value="en attente">En attente</option>
            </select>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Ajouter</button>
            <a href="index.php?action=listProjets" class="btn btn-secondary">Retour à la liste</a>
        </div>
    </form>
</div>
</body>
</html>