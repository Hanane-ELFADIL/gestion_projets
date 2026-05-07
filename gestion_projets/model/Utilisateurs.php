<?php
class Utilisateur {
    private $id;
    private $nom;
    private $prenom;
    private $email;

    public static function getAll() {
        $db = Database::getInstance();
        $req = $db->query('SELECT * FROM utilisateurs');
        return $req->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function getById($id) {
        $db = Database::getInstance();
        $req = $db->prepare('SELECT * FROM utilisateurs WHERE id = ?');
        $req->execute([$id]);
        return $req->fetch(PDO::FETCH_ASSOC);
    }
}
?>