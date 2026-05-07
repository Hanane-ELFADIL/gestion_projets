<?php
require_once 'model/Projet.php';
require_once 'model/Utilisateurs.php';

class UtilisateurController {
    public function listUsers() {
        $utilisateurs = Utilisateur::getAll();
        return $utilisateurs;
    }

    public function assignUser() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id_projet = $_POST['id_projet'];
            $id_utilisateur = $_POST['id_utilisateur'];
            
            Projet::assignUser($id_projet, $id_utilisateur);
            header('Location: index.php?action=listProjets');
            exit();
        } else {
            $projets = Projet::getAll();
            $utilisateurs = Utilisateur::getAll();
            require_once 'view/affectation.php';
        }
    }
}
?>