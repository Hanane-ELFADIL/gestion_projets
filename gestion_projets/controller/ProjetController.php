<?php
require_once 'model/Projet.php';
require_once 'model/Utilisateurs.php';

class ProjetController {
    public function listProjets() {
        $projets = Projet::getAll();
        require_once 'view/projetsList.php';
    }

    public function addProjet() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $titre = $_POST['titre'];
            $description = $_POST['description'];
            $date_debut = $_POST['date_debut'];
            $date_fin = $_POST['date_fin'];
            $statut = $_POST['statut'];
            
            Projet::add($titre, $description, $date_debut, $date_fin, $statut);
            header('Location: index.php?action=listProjets');
            exit();
        } else {
            require_once 'view/projetAdd.php';
        }
    }
}
?>