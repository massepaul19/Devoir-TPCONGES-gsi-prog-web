# TP WEB AVANCÉ - PHP

**Auteur:** PAUL-BASTHYLLE MASSE MASSE  
**Version:** 1.0.0  
**Date:** Décembre 2025  
**Cours:** Web Avancé - TP N°2 : PHP Avancé  

---

## 📋 Description du projet

Ce projet implémente **3 exercices progressifs en PHP** couvrant les concepts essentiels du développement web :

1. ✅ **Système d'authentification avec sessions PHP**
2. ✅ **Application CRUD complète avec MySQL**
3. ✅ **Mini jeu de combat en POO (Solo & Multijoueur)**

### Note technique
Ce projet a été développé en utilisant :
- PHP 7.4+
- MySQL/MariaDB
- Architecture MVC simplifiée
- Programmation Orientée Objet (POO)
- Design responsive avec CSS3
- Animations JavaScript

---

## 🛠️ Prérequis

Avant de commencer, assurez-vous d'avoir installé sur votre système :

```bash
# Vérifier PHP
php -v

# Vérifier MySQL
mysql --version

# Si non installés (Ubuntu/Debian) :
sudo apt-get update
sudo apt-get install php mysql-server phpmyadmin
```

---

## 📁 Structure du projet

```
Tp PHP/
├── Exercice1/                          # 🔐 Système d'authentification
│   ├── config.php                     # Constantes de connexion
│   ├── login.php                      # Formulaire de connexion
│   ├── validation.php                 # Traitement authentification
│   └── accueil.php                    # Page protégée
│
├── Exercice2/                          # 💾 Application CRUD
│   ├── config.php                     # Connexion base de données
│   ├── index.php                      # Page principale (liste + ajout)
│   ├── ajouter.php                    # Traitement ajout
│   ├── modifier.php                   # Modification d'exercice
│   ├── supprimer.php                  # Suppression avec confirmation
│   ├── test.php                       # Test connexion DB
│   └── static/
│       └── style.css                  # Feuille de style
│
├── Exercice3/                          # 🎮 Mini jeu de combat
│   ├── config.php                     # Connexion base de données
│   ├── index.php                      # 🏠 Page d'accueil (choix mode)
│   │
│   ├── Guerrier.php                   # 🗡️ Classe Guerrier (mode solo)
│   ├── jeu_solo.php                   # Mode solo
│   │
│   ├── GuerrierMulti.php              # 👥 Classe Guerrier (multijoueur)
│   ├── login_multi.php                # Connexion multijoueur
│   ├── jeu_multi.php                  # Mode multijoueur
│   │
│   └── static/
│       ├── styles/
│       │   └── style.css              # Design professionnel
│       └── js/
│           └── animation.js           # Animations de combat
│
├── TP_CONGES.pdf                       # 📄 Énoncé du TP
└── README.md                           # 📖 Ce fichier
```

---

## 🚀 Démarrage rapide

### 1️⃣ Configuration de la base de données

#### Pour l'Exercice 2 (CRUD)

```sql
-- Dans phpMyAdmin, exécuter :
CREATE DATABASE TP6;
USE TP6;

CREATE TABLE exercice (
    id INT PRIMARY KEY AUTO_INCREMENT,
    titre VARCHAR(255) NOT NULL,
    auteur VARCHAR(100) NOT NULL,
    date_creation DATE NOT NULL
);
```

#### Pour l'Exercice 3 (Jeu de combat)

```sql
-- Dans phpMyAdmin, exécuter :
CREATE DATABASE combat;
USE combat;

-- Table des utilisateurs (pour multijoueur)
CREATE TABLE utilisateur (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
);

-- Table des guerriers
CREATE TABLE guerrier (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(100) UNIQUE NOT NULL,
    degats INT DEFAULT 0,
    proprietaire_id INT NULL,
    FOREIGN KEY (proprietaire_id) REFERENCES utilisateur(id) ON DELETE CASCADE
);

-- Insérer des utilisateurs de test
INSERT INTO utilisateur (username, password) VALUES 
('test', 'test123'),
('paul', 'paul123');
```

### 2️⃣ Configuration des fichiers config.php

Modifiez les fichiers `config.php` selon vos identifiants MySQL :

```php
<?php
$host = 'localhost';
$dbname = 'TP6';  // ou 'combat' pour l'exercice 3
$user = 'VOTRE_USERNAME';
$password = 'VOTRE_PASSWORD';
// ...
?>
```

### 3️⃣ Lancer le serveur PHP

```bash
# Se placer dans le dossier du projet
cd ~/Bureau/Devoir\ conges/Tp\ PHP

# Lancer le serveur PHP intégré
php -S localhost:3000

# Le serveur est maintenant accessible sur http://localhost:3000
```

---

## 📚 Les 3 Exercices

### **Exercice 1 : Système d'authentification avec sessions (6 points)** ✅

#### Objectif
Créer un système de connexion sécurisé avec gestion de sessions PHP.

#### Concepts abordés
- `session_start()` : Initialisation des sessions
- Variables `$_SESSION` : Stockage de données utilisateur
- `header('Location: ...')` : Redirections PHP
- `require()` : Inclusion de fichiers
- Protection des pages avec vérification de session
- Gestion des erreurs (codes 1, 2, 3)
- Déconnexion avec `session_destroy()`

#### Structure de l'exercice

| Fichier | Rôle |
|---------|------|
| **config.php** | Définit les constantes USERLOGIN et USERPASS |
| **login.php** | Formulaire de connexion + affichage des erreurs |
| **validation.php** | Vérifie les identifiants + gère la session |
| **accueil.php** | Page protégée accessible uniquement si connecté |

#### Identifiants de test
- **Login :** `itisme`
- **Mot de passe :** `justme`

#### Accès
```
http://localhost:3000/Exercice1/login.php
```

#### Fonctionnalités
✅ Connexion avec login/mot de passe  
✅ Messages d'erreur adaptés (champs vides, identifiants incorrects)  
✅ Page d'accueil protégée  
✅ Déconnexion sécurisée  
✅ Impossible d'accéder à accueil.php sans être connecté

---

### **Exercice 2 : CRUD avec PHP et MySQL (10 points)** ✅

#### Objectif
Développer une application complète de gestion d'exercices avec les 4 opérations CRUD.

#### Concepts abordés
- **PDO (PHP Data Objects)** : Connexion sécurisée à MySQL
- **Requêtes préparées** : Protection contre les injections SQL
- **CRUD complet** :
  - **C**reate : Ajout d'exercices
  - **R**ead : Affichage de la liste
  - **U**pdate : Modification d'exercices
  - **D**elete : Suppression avec confirmation
- Gestion des erreurs avec `try/catch`
- Affichage dynamique avec boucles `foreach`
- Messages de succès/échec

#### Structure de l'exercice

| Fichier | Rôle |
|---------|------|
| **config.php** | Connexion PDO à la base de données |
| **index.php** | Page principale : formulaire d'ajout + liste des exercices |
| **ajouter.php** | Traitement de l'ajout (INSERT) |
| **modifier.php** | Formulaire + traitement modification (UPDATE) |
| **supprimer.php** | Confirmation + traitement suppression (DELETE) |
| **test.php** | Test de connexion à la base de données |
| **static/style.css** | Mise en forme professionnelle |

#### Accès
```
http://localhost:3000/Exercice2/index.php
```

#### Fonctionnalités
✅ Ajout d'exercices avec titre, auteur et date  
✅ Affichage dans un tableau HTML  
✅ Modification d'un exercice existant  
✅ Suppression avec page de confirmation  
✅ Messages de succès/échec pour chaque action  
✅ Design professionnel avec CSS

#### Schéma de la base de données
```
Table : exercice
├── id (INT, PRIMARY KEY, AUTO_INCREMENT)
├── titre (VARCHAR 255)
├── auteur (VARCHAR 100)
└── date_creation (DATE)
```

---

### **Exercice 3 : Mini jeu de combat (8 points)** ✅

#### Objectif
Créer un jeu de combat en POO avec deux modes : Solo et Multijoueur.

#### Concepts abordés (POO)
- **Classes et objets** : Encapsulation de la logique
- **Constructeur** : `__construct()`
- **Propriétés privées** : Encapsulation des données
- **Méthodes publiques** : Interface de la classe
- **Méthodes statiques** : `getTous()`, `getMesGuerriers()`
- **Héritage de fonctionnalités** (GuerrierMulti)

#### Architecture du jeu

```
┌─────────────────────────────────────────────┐
│            index.php                        │
│        (Page d'accueil)                     │
│   • Choix du mode de jeu                    │
│   • Design attractif                        │
└──────────────┬──────────────────────────────┘
               │
       ┌───────┴───────┐
       │               │
   Solo Mode      Multi Mode
       │               │
       ▼               ▼
 jeu_solo.php    login_multi.php
       │               │
 Guerrier.php          ▼
                 jeu_multi.php
                       │
                 GuerrierMulti.php
```

#### Mode Solo

**Fichiers :**
- `jeu_solo.php` : Interface du jeu
- `Guerrier.php` : Classe Guerrier

**Fonctionnalités :**
- ✅ Création de plusieurs guerriers
- ✅ Combat entre 2 guerriers au choix
- ✅ Gestion des points de vie (0-100)
- ✅ Chaque coup inflige 5 dégâts
- ✅ Mort et suppression à 100 dégâts
- ✅ Animations de combat (shake, particules)
- ✅ Barres de vie animées

**Accès :**
```
http://localhost:3000/Exercice3/jeu_solo.php
```

#### Mode Multijoueur

**Fichiers :**
- `login_multi.php` : Connexion des joueurs
- `jeu_multi.php` : Interface multijoueur
- `GuerrierMulti.php` : Classe Guerrier avec propriétaire

**Fonctionnalités :**
- ✅ Système de connexion par joueur
- ✅ Chaque joueur possède ses guerriers
- ✅ Combat PvP (Player vs Player)
- ✅ Affichage du propriétaire de chaque guerrier
- ✅ Impossible d'attaquer ses propres guerriers
- ✅ Interface distinguant "mes guerriers" des autres

**Accès :**
```
http://localhost:3000/Exercice3/login_multi.php
```

**Comptes de test :**
- test / test123
- paul / paul123

#### Classe Guerrier (POO)

```php
class Guerrier {
    private $id;
    private $nom;
    private $degats;
    private $pdo;
    
    // Constructeur
    public function __construct($pdo, $nom = null)
    
    // Créer un nouveau guerrier
    public function creer($nom)
    
    // Charger depuis la BDD
    private function charger()
    
    // Frapper un autre guerrier
    public function frapper($cible)
    
    // Recevoir des dégâts
    public function recevoirDegats($points)
    
    // Sauvegarder dans la BDD
    private function sauvegarder()
    
    // Supprimer (mort)
    private function mourir()
    
    // Getters
    public function getNom()
    public function getDegats()
}
```

#### Logique du jeu

```
1. Création d'un guerrier
   → INSERT dans la BDD (nom, degats=0)

2. Combat entre 2 guerriers
   → guerrier1.frapper(guerrier2)
   → guerrier2.recevoirDegats(5)
   → guerrier2.degats += 5

3. Vérification de la mort
   → Si degats >= 100
   → DELETE FROM guerrier WHERE id = ...
   → Message "Guerrier X est mort !"

4. Sauvegarde automatique
   → UPDATE guerrier SET degats = ... WHERE id = ...
```

#### Schéma de la base de données

```
Table : utilisateur (multijoueur uniquement)
├── id (INT, PRIMARY KEY, AUTO_INCREMENT)
├── username (VARCHAR 50, UNIQUE)
└── password (VARCHAR 255)

Table : guerrier
├── id (INT, PRIMARY KEY, AUTO_INCREMENT)
├── nom (VARCHAR 100, UNIQUE)
├── degats (INT, DEFAULT 0)
└── proprietaire_id (INT, NULL, FOREIGN KEY → utilisateur.id)
    (NULL pour mode solo, INT pour multijoueur)
```

#### Animations et effets visuels

**CSS (static/styles/style.css) :**
- ✅ Dégradés modernes
- ✅ Barres de vie animées avec effet shimmer
- ✅ Cartes de guerriers avec hover effects
- ✅ Design responsive
- ✅ Glassmorphism

**JavaScript (static/js/animation.js) :**
- ✅ Animation d'apparition progressive
- ✅ Effet shake lors des coups
- ✅ Particules explosives (💥, ⚡, 💫)
- ✅ Sparkles au survol (✨)
- ✅ Transitions fluides

---

## 🎨 Design et UX

### Principes appliqués
- **Design moderne** : Gradients, ombres, glassmorphism
- **Responsive** : Adapté mobile, tablette, desktop
- **Animations fluides** : Transitions CSS + JavaScript
- **Feedback visuel** : Messages colorés, effets au clic
- **UX intuitive** : Navigation claire, confirmations importantes

### Palette de couleurs
```css
Primaire : #667eea (Bleu violet)
Secondaire : #764ba2 (Violet)
Succès : #4CAF50 (Vert)
Erreur : #f44336 (Rouge)
Avertissement : #ff6600 (Orange)
```

---

## 📝 Notes techniques importantes

### Sessions PHP

```php
// Démarrer une session (TOUJOURS en premier)
session_start();

// Stocker des données
$_SESSION['user_id'] = 123;
$_SESSION['username'] = 'paul';

// Lire des données
echo $_SESSION['username'];

// Vérifier l'existence
if(isset($_SESSION['user_id'])) {
    // Utilisateur connecté
}

// Détruire la session
session_destroy();
```

### PDO et sécurité

```php
// ✅ BON : Requête préparée (protection SQL injection)
$sql = "SELECT * FROM exercice WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $id]);

// ❌ MAUVAIS : Concaténation directe
$sql = "SELECT * FROM exercice WHERE id = $id";  // DANGER !
```

### Redirections PHP

```php
// Redirection simple
header('Location: index.php');
exit();  // IMPORTANT : arrêter l'exécution

// Redirection avec paramètres GET
header('Location: login.php?erreur=1');
exit();
```

### Conversion ASCII (pour le jeu)

```php
// Nombre → ASCII
$nombre = 5;
$ascii = chr(48 + $nombre);  // '5'

// ASCII → Nombre
$ascii = '5';
$nombre = ord($ascii) - 48;  // 5
```

---

## 🐛 Résolution de problèmes courants

### Erreur : "Cannot modify header information"

**Cause :** Du texte ou espace a été envoyé avant `header()`

**Solution :**
```php
<?php
// PAS D'ESPACE ICI
session_start();
// Code...
header('Location: page.php');
exit();
?>
```

### Erreur : "Access denied for user"

**Cause :** Identifiants MySQL incorrects dans `config.php`

**Solution :**
```php
$user = 'root';  // Vérifier le nom d'utilisateur
$password = '';  // Vérifier le mot de passe
```

### Erreur : "Table doesn't exist"

**Cause :** Base de données non créée

**Solution :**
1. Ouvrir phpMyAdmin
2. Exécuter les scripts SQL de création
3. Vérifier le nom de la base dans `config.php`

### Le CSS ne se charge pas

**Cause :** Chemin incorrect

**Solution :**
```php
// Dans le fichier PHP
<link rel="stylesheet" href="static/style.css">
// OU
<link rel="stylesheet" href="static/styles/style.css">
```

### Les animations ne marchent pas

**Cause :** JavaScript non chargé

**Solution :**
```html
<!-- Avant la fermeture de </body> -->
<script src="static/js/animation.js"></script>
```

---

## 🎯 Commandes utiles

### Lancer le serveur PHP

```bash
# Dans le dossier du projet
php -S localhost:3000

# Avec un port différent
php -S localhost:8000

# Avec affichage détaillé
php -S localhost:3000 -t .
```

### Tester la connexion MySQL

```bash
# En ligne de commande
mysql -u root -p

# Dans MySQL
SHOW DATABASES;
USE TP6;
SHOW TABLES;
SELECT * FROM exercice;
```

### Vérifier les erreurs PHP

```bash
# Afficher les erreurs dans php.ini
display_errors = On
error_reporting = E_ALL

# Ou dans le code PHP
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
```

---

## 📊 Grille d'évaluation

| Exercice | Points | Critères |
|----------|--------|----------|
| **Exercice 1** | 6 pts | Sessions, redirections, protection des pages |
| **Exercice 2** | 10 pts | CRUD complet, PDO, sécurité SQL |
| **Exercice 3** | 8 pts | POO, architecture modulaire, animations |
| **TOTAL** | **24 pts** | |

### Bonus potentiels
- ✅ Design moderne et responsive (+2 pts)
- ✅ Animations JavaScript (+2 pts)
- ✅ Architecture professionnelle (+2 pts)
- ✅ Documentation complète (+1 pt)

---

## 📖 Ressources

- [Documentation PHP officielle](https://www.php.net/manual/fr/)
- [Tutoriel PDO](https://www.php.net/manual/fr/book.pdo.php)
- [Sessions PHP](https://www.php.net/manual/fr/book.session.php)
- [POO en PHP](https://www.php.net/manual/fr/language.oop5.php)
- [MDN Web Docs - CSS](https://developer.mozilla.org/fr/docs/Web/CSS)
- [MDN Web Docs - JavaScript](https://developer.mozilla.org/fr/docs/Web/JavaScript)

---

## 👨‍💻 Auteur

**PAUL-BASTHYLLE MASSE MASSE**  
Étudiant Chercheur 
Décembre 2025

---

## 📄 Licence

Ce projet est réalisé dans le cadre d'un TP académique.

---

**Bon courage pour le rendu ! 🚀**
