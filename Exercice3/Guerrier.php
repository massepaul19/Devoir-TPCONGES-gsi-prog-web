<?php

//unpeu comme en java je déclare ma classe

class Guerrier {
    private $id;
    private $nom;
    private $degats;
    private $pdo;
    
    public function __construct($pdo, $nom = null) {
        $this->pdo = $pdo;
        if($nom) {
            $this->nom = $nom;
            $this->charger();
        }
    }
    
    // cette méthode crée un nouveau guerrier dans la base de données

    public function creer($nom) {
        $this->nom = $nom;
        $this->degats = 0;
        $sql = "INSERT INTO guerrier (nom, degats) VALUES (:nom, 0)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':nom' => $nom]);
        $this->id = $this->pdo->lastInsertId();
    }
    
    //Ici je créé une méthode pour charger les données du guerrier depuis la base de données

    private function charger() {
        $sql = "SELECT * FROM guerrier WHERE nom = :nom";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':nom' => $this->nom]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        if($data) {
            $this->id = $data['id'];
            $this->degats = $data['degats'];
        }
    }
    
    //méthode pour frapper un autre guerrier

    public function frapper($cible) {
        if($cible->recevoirDegats(5)) {
            return "⚔️ " . $this->nom . " frappe " . $cible->getNom() . " ! (5 dégâts)";
        } else {
            return "💀 " . $this->nom . " tue " . $cible->getNom() . " !";
        }
    }
    
    //méthode pour recevoir des dégâts

    public function recevoirDegats($points) {
        $this->degats += $points;
        if($this->degats >= 100) {
            $this->mourir();
            return false;
        } else {
            $this->sauvegarder();
            return true;
        }
    }
    
    //méthode pour sauvegarder l'état du guerrier dans la base de données

    private function sauvegarder() {
        $sql = "UPDATE guerrier SET degats = :degats WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':degats' => $this->degats, ':id' => $this->id]);
    }
    
    //méthode pour supprimer le guerrier de la base de données

    private function mourir() {
        $sql = "DELETE FROM guerrier WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $this->id]);
    }
    
    // getters et setters 

    public function getNom() { return $this->nom; }
    public function getDegats() { return $this->degats; }
    
    public static function getTous($pdo) {
        $sql = "SELECT * FROM guerrier WHERE proprietaire_id IS NULL ORDER BY degats ASC";
        return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>