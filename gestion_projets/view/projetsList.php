<!DOCTYPE html>
<html>
<head>
    <title>Liste des Projets</title>
    <link rel="stylesheet" href="style.css">
    
</head>
<body>
<div class="projects-container">
    <div class="projects-header">
        <h1>Liste des Projets</h1>
        <div class="action-buttons">
            <a href="index.php?action=addProjet" class="btn btn-primary">
                <i class="fas fa-plus"></i> Ajouter un projet
            </a>
            <a href="index.php?action=assignUser" class="btn btn-secondary">
                <i class="fas fa-user-plus"></i> Affecter un utilisateur
            </a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="projects-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Titre</th>
                    <th>Description</th>
                    <th>Date début</th>
                    <th>Date fin</th>
                    <th>Statut</th>
                    
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td>Site web agence de voyages</td>
                    <td>Développement du nouveau site pour une agence de voyages</td>
                    <td>2023-12-15</td>
                    <td>2023-02-10</td>
                    <td><span class="status-badge status-completed">Terminé</span></td>
                    <td class="action-icons">
                        <a href="#" title="Éditer"><i class="fas fa-edit"></i></a>
                        <a href="#" title="Supprimer"><i class="fas fa-trash"></i></a>
                    </td>
                </tr>
                <tr>
                    <td>2</td>
                    <td>Application mobile</td>
                    <td>Création application iOS/Android</td>
                    <td>2023-03-01</td>
                    <td>-</td>
                    <td><span class="status-badge status-in-progress">En cours</span></td>
                    <td class="action-icons">
                        <a href="#" title="Éditer"><i class="fas fa-edit"></i></a>
                        <a href="#" title="Supprimer"><i class="fas fa-trash"></i></a>
                    </td>
                </tr>
                <tr>
                    <td>3</td>
                    <td>Jeux</td>
                    <td>Nouvelle jeux pour les enfants</td>
                    <td>2023-05-10</td>
                    <td>2023-06-05</td>
                    <td><span class="status-badge status-pending">En attente</span></td>
                    <td class="action-icons">
                        <a href="#" title="Éditer"><i class="fas fa-edit"></i></a>
                        <a href="#" title="Supprimer"><i class="fas fa-trash"></i></a>
                    </td>
                </tr>
                <tr>
                    <td>4</td>
                    <td>Site WEB</td>
                    <td>Site WEB pour une entreprise en ligne</td>
                    <td>2025-05-28</td>
                    <td>2025-06-28</td>
                    <td><span class="status-badge status-pending">En attente</span></td>
                    <td class="action-icons">
                        <a href="#" title="Éditer"><i class="fas fa-edit"></i></a>
                        <a href="#" title="Supprimer"><i class="fas fa-trash"></i></a>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>