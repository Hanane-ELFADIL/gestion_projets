<?php
class Projet {
    private $id;
    private $titre;
    private $description;
    private $date_debut;
    private $date_fin;
    private $statut;

    public static function getAll() {
        $db = Database::getInstance();
        $req = $db->query('SELECT * FROM projets');
        return $req->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function add($titre, $description, $date_debut, $date_fin, $statut) {
        $db = Database::getInstance();
        $req = $db->prepare('INSERT INTO projets (titre, description, date_debut, date_fin, statut) VALUES (?, ?, ?, ?, ?)');
        return $req->execute([$titre, $description, $date_debut, $date_fin, $statut]);
    }

    public static function assignUser($id_projet, $id_utilisateur) {
        $db = Database::getInstance();
        $req = $db->prepare('INSERT INTO projets_utilisateurs (id_projet, id_utilisateur) VALUES (?, ?)');
        return $req->execute([$id_projet, $id_utilisateur]);
    }
}
?>