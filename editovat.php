<?php
// editovat.php
require_once 'config.php';
require_once 'menu.php';

$zprava = '';
$kniha = null;

// Kontrola ID knihy
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: prehled.php');
    exit;
}

$id = $_GET['id'];

// Načtení knihy z databáze
try {
    $sql = "SELECT * FROM knihy WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id]);
    $kniha = $stmt->fetch();
    
    if (!$kniha) {
        header('Location: prehled.php');
        exit;
    }
} catch (PDOException $e) {
    $zprava = '<div class="error">Chyba při načítání knihy: ' . $e->getMessage() . '</div>';
}

// Zpracování formuláře po odeslání
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $isbn = trim($_POST['isbn'] ?? '');
    $jmeno_autora = trim($_POST['jmeno_autora'] ?? '');
    $prijmeni_autora = trim($_POST['prijmeni_autora'] ?? '');
    $nazev_knihy = trim($_POST['nazev_knihy'] ?? '');
    $popis = trim($_POST['popis'] ?? '');
    
// Validace
if (empty($isbn) || empty($jmeno_autora) || empty($prijmeni_autora) || empty($nazev_knihy)) {
    $zprava = '<div class="error">Prosím vyplňte všechna povinná pole!</div>';
} else {
    try {
        $sql = "UPDATE knihy SET 
					isbn = :isbn,
                    jmeno_autora = :jmeno_autora,
                    prijmeni_autora = :prijmeni_autora,
                    nazev_knihy = :nazev_knihy,
                    popis = :popis
                    WHERE id = :id";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':isbn' => $isbn,
                ':jmeno_autora' => $jmeno_autora,
                ':prijmeni_autora' => $prijmeni_autora,
                ':nazev_knihy' => $nazev_knihy,
                ':popis' => $popis,
                ':id' => $id
            ]);
            
            $zprava = '<div class="success">Kniha byla úspěšně aktualizována!</div>';
            
            // Znovu načtení aktualizovaných dat
            $sql = "SELECT * FROM knihy WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':id' => $id]);
            $kniha = $stmt->fetch();
            
        } catch (PDOException $e) {
            $zprava = '<div class="error">Chyba při aktualizaci knihy: ' . $e->getMessage() . '</div>';
        }
    }
}
?>

<h1>Upravit knihu</h1>

<?php echo $zprava; ?>

<?php if ($kniha): ?>
<form method="POST" action="editovat.php?id=<?php echo $id; ?>">
    <div class="form-group">
        <label for="isbn">ISBN: *</label>
        <input type="text" id="isbn" name="isbn" value="<?php echo htmlspecialchars($kniha['isbn']); ?>" required>
    </div>
    
    <div class="form-group">
        <label for="jmeno_autora">Křestní jméno autora: *</label>
        <input type="text" id="jmeno_autora" name="jmeno_autora" value="<?php echo htmlspecialchars($kniha['jmeno_autora']); ?>" required>
    </div>
    
    <div class="form-group">
        <label for="prijmeni_autora">Příjmení autora: *</label>
        <input type="text" id="prijmeni_autora" name="prijmeni_autora" value="<?php echo htmlspecialchars($kniha['prijmeni_autora']); ?>" required>
    </div>
    
    <div class="form-group">
        <label for="nazev_knihy">Název knihy: *</label>
        <input type="text" id="nazev_knihy" name="nazev_knihy" value="<?php echo htmlspecialchars($kniha['nazev_knihy']); ?>" required>
    </div>
    
    <div class="form-group">
        <label for="popis">Popis:</label>
        <textarea id="popis" name="popis"><?php echo htmlspecialchars($kniha['popis']); ?></textarea>
    </div>
    
    <button type="submit">Uložit změny</button>
    <a href="prehled.php" style="margin-left: 10px; display: inline-block; padding: 12px 30px; background-color: #666; color: white; text-decoration: none; border-radius: 4px;">Zpět na přehled</a>
</form>
<?php endif; ?>

</div>
</body>
</html>