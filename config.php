<?php
// config.php - SQLite verze
$dbPath = __DIR__ . '/database/knihy.db';
$dbDir = dirname($dbPath);

// Vytvoření adresáře, pokud neexistuje
if (!file_exists($dbDir)) {
    mkdir($dbDir, 0755, true);
}

try {
    $pdo = new PDO("sqlite:$dbPath");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
    // Zapnutí cizích klíčů (foreign keys)
    $pdo->exec("PRAGMA foreign_keys = ON");
    
    // Vytvoření tabulky
    $sql = "CREATE TABLE IF NOT EXISTS knihy (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        isbn TEXT NOT NULL,
        jmeno_autora TEXT NOT NULL COLLATE NOCASE,
        prijmeni_autora TEXT NOT NULL COLLATE NOCASE,
        nazev_knihy TEXT NOT NULL COLLATE NOCASE,
        popis TEXT,
        datum_pridani DATETIME DEFAULT CURRENT_TIMESTAMP
    )";
    
    $pdo->exec($sql);
    
} catch(PDOException $e) {
    die("Chyba připojení k databázi: " . $e->getMessage());
}
?>