<?php
class GuerrierMulti {
    private $id;
    private $nom;
    private $degats;
    private $proprietaire_id;
    private $pdo;
    
    public function __construct($pdo, $nom = null) {
        $this->pdo = $pdo;
        if($nom) {
            $this->nom = $nom;
            $this->charger();
        }
    }
    
    public function creer($nom, $proprietaire_id) {
        $this->nom = $nom;
        $this->degats = 0;
        $this->proprietaire_id = $proprietaire_id;
        $sql = "INSERT INTO guerrier (nom, degats, proprietaire_id) VALUES (:nom, 0, :prop)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':nom' => $nom, ':prop' => $proprietaire_id]);
        $this->id = $this->pdo->lastInsertId();
    }
    
    private function charger() {
        $sql = "SELECT * FROM guerrier WHERE nom = :nom";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':nom' => $this->nom]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        if($data) {
            $this->id = $data['id'];
            $this->degats = $data['degats'];
            $this->proprietaire_id = $data['proprietaire_id'];
        }
    }
    
    public function frapper($cible) {
        if($cible->recevoirDegats(5)) {
            return "⚔️ " . $this->nom . " frappe " . $cible->getNom() . " ! (5 dégâts)";
        } else {
            return "💀 " . $this->nom . " tue " . $cible->getNom() . " !";
        }
    }
    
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
    
    private function sauvegarder() {
        $sql = "UPDATE guerrier SET degats = :degats WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':degats' => $this->degats, ':id' => $this->id]);
    }
    
    private function mourir() {
        $sql = "DELETE FROM guerrier WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $this->id]);
    }
    
    public function getNom() { return $this->nom; }
    public function getDegats() { return $this->degats; }
    public function getProprietaire() { return $this->proprietaire_id; }
    
    public static function getTous($pdo) {
        $sql = "SELECT g.*, u.username FROM guerrier g 
                LEFT JOIN utilisateur u ON g.proprietaire_id = u.id 
                WHERE g.proprietaire_id IS NOT NULL 
                ORDER BY g.degats ASC";
        return $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public static function getMesGuerriers($pdo, $user_id) {
        $sql = "SELECT * FROM guerrier WHERE proprietaire_id = :id ORDER BY degats ASC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id' => $user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>