<?php
// vlozit.php
require_once 'config.php';
require_once 'menu.php';

$zprava = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Zpracování formuláře po odeslání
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
            $sql = "INSERT INTO knihy (isbn, jmeno_autora, prijmeni_autora, nazev_knihy, popis) 
                    VALUES (:isbn, :jmeno_autora, :prijmeni_autora, :nazev_knihy, :popis)";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':isbn' => $isbn,
                ':jmeno_autora' => $jmeno_autora,
                ':prijmeni_autora' => $prijmeni_autora,
                ':nazev_knihy' => $nazev_knihy,
                ':popis' => $popis
            ]);
            
            $zprava = '<div class="success">Kniha byla úspěšně přidána!</div>';
            
            // Vyčištění formuláře
            $isbn = $jmeno_autora = $prijmeni_autora = $nazev_knihy = $popis = '';
            
        } catch (PDOException $e) {
            $zprava = '<div class="error">Chyba při ukládání knihy: ' . $e->getMessage() . '</div>';
        }
    }
}
?>

<h1>Vložit novou knihu</h1>

<?php echo $zprava; ?>

<form method="POST" action="vlozit.php">
    <div class="form-group">
        <label for="isbn">ISBN: *</label>
        <input type="text" id="isbn" name="isbn" value="<?php echo htmlspecialchars($_POST['isbn'] ?? ''); ?>" required>
    </div>
    
    <div class="form-group">
        <label for="jmeno_autora">Křestní jméno autora: *</label>
        <input type="text" id="jmeno_autora" name="jmeno_autora" value="<?php echo htmlspecialchars($_POST['jmeno_autora'] ?? ''); ?>" required>
    </div>
    
    <div class="form-group">
        <label for="prijmeni_autora">Příjmení autora: *</label>
        <input type="text" id="prijmeni_autora" name="prijmeni_autora" value="<?php echo htmlspecialchars($_POST['prijmeni_autora'] ?? ''); ?>" required>
    </div>
    
    <div class="form-group">
        <label for="nazev_knihy">Název knihy: *</label>
        <input type="text" id="nazev_knihy" name="nazev_knihy" value="<?php echo htmlspecialchars($_POST['nazev_knihy'] ?? ''); ?>" required>
    </div>
    
    <div class="form-group">
        <label for="popis">Popis:</label>
        <textarea id="popis" name="popis"><?php echo htmlspecialchars($_POST['popis'] ?? ''); ?></textarea>
    </div>
    
    <button type="submit">Uložit knihu</button>
</form>

</div>
</body>
</html>