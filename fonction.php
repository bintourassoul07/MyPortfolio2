<?php
// On ne charge qu'une seule fois la connexion qui crée la variable $pdo
require_once __DIR__ . '/db.php';

// --- Utilitaires ---
function champ_requis($valeur): bool { return !empty(trim($valeur)); }
function nettoyer(string $valeur): string { return htmlspecialchars(trim($valeur)); }

// --- Sécurité et Auth ---
function genererTokenCSRF(): string {
    if (session_status() === PHP_SESSION_NONE) session_start();
    if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf_token'];
}

function verifierTokenCSRF(string $token): bool {
    if (session_status() === PHP_SESSION_NONE) session_start();
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function verifierAuthentification() {
    if (session_status() === PHP_SESSION_NONE) session_start();
    if (!isset($_SESSION['admin_id'])) {
        header('Location: connexion.php');
        exit();
    }
}

// --- Statistiques et Visites ---
function enregistrerVisite(): void {
    global $pdo;
    if (!isset($pdo)) return;
    
    $ip = !empty($_SERVER['HTTP_X_FORWARDED_FOR']) ? trim(explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'])[0]) : $_SERVER['REMOTE_ADDR'];
    $page = $_SERVER['REQUEST_URI'];
    
    try {
        $stmt = $pdo->prepare("INSERT INTO visites (adresse_ip, page) VALUES (?, ?)");
        $stmt->execute([$ip, $page]);
    } catch (PDOException $e) {
        error_log("Échec visite : " . $e->getMessage());
    }
}

function compterElements(string $table, string $condition = ''): int {
    global $pdo;
    try {
        $sql = "SELECT COUNT(*) FROM $table" . ($condition ? " WHERE $condition" : "");
        return (int)$pdo->query($sql)->fetchColumn();
    } catch (PDOException $e) {
        return 0;
    }
}

function getDernieresVisites(): array {
    global $pdo;
    try {
        return $pdo->query("SELECT adresse_ip, page, date_visite FROM visites ORDER BY date_visite DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) { return []; }
}

function getDernieresDemandes(): array {
    global $pdo;
    try {
        return $pdo->query("SELECT nom, type_projet AS sujet, date_demande as date_envoi FROM demandes_projet ORDER BY date_demande DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) { return []; }
}

// --- Gestion des Projets ---
function obtenirTousLesProjets(string $recherche = ''): array {
    global $pdo;
    if ($recherche !== '') {
        $stmt = $pdo->prepare("SELECT * FROM projets WHERE titre LIKE :recherche OR description LIKE :recherche ORDER BY id DESC");
        $stmt->execute(['recherche' => '%' . $recherche . '%']);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } else {
        return $pdo->query("SELECT * FROM projets ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
    }
}

function obtenirProjetParId(int $id): ?array {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM projets WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
}

function ajouterProjet($titre, $description, $lien, $image, $technologies) {
    global $pdo;
    $chemin_image = "../images/" . $image;
    $sql = "INSERT INTO projets (titre, description, lien, image, technologies, date_creation) 
            VALUES (:titre, :description, :lien, :image, :tech, NOW())";
    
    $req = $pdo->prepare($sql);
    $req->execute([
        'titre' => $titre,
        'description' => $description,
        'lien' => $lien,
        'image' => $chemin_image,
        'tech' => $technologies
    ]);
}

function modifierProjet($id, $titre, $description, $lien, $image, $technologies) {
    global $pdo;
    $req = $pdo->prepare("UPDATE projets SET titre=?, description=?, lien=?, image=?, technologies=? WHERE id=?");
    $req->execute([$titre, $description, $lien, $image, $technologies, $id]);
}

function supprimerProjet($id) {
    global $pdo;
    $req = $pdo->prepare("DELETE FROM projets WHERE id = ?");
    $req->execute([$id]);
}
?>