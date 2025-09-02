<?php
// vyhledat.php
require_once 'config.php';
require_once 'menu.php';

$vysledky = [];
$hledano = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $prijmeni_autora = trim($_POST['prijmeni_autora'] ?? '');
    $jmeno_autora = trim($_POST['jmeno_autora'] ?? '');
    $nazev_knihy = trim($_POST['nazev_knihy'] ?? '');
    $isbn = trim($_POST['isbn'] ?? '');
    
    // Kontrola, zda je alespoň jedno pole vyplněno
    if (empty($prijmeni_autora) && empty($jmeno_autora) && empty($nazev_knihy) && empty($isbn)) {
        echo '<div class="error">Prosím vyplňte alespoň jedno vyhledávací kritérium!</div>';
    } else {
        $hledano = true;
        
        // Sestavení SQL dotazu
        $sql = "SELECT * FROM knihy WHERE 1=1";
        $params = [];
        
        if (!empty($prijmeni_autora)) {
            $sql .= " AND prijmeni_autora LIKE :prijmeni_autora";
            $params[':prijmeni_autora'] = '%' . $prijmeni_autora . '%';
        }
        
        if (!empty($jmeno_autora)) {
            $sql .= " AND jmeno_autora LIKE :jmeno_autora";
            $params[':jmeno_autora'] = '%' . $jmeno_autora . '%';
        }
        
        if (!empty($nazev_knihy)) {
            $sql .= " AND nazev_knihy LIKE :nazev_knihy";
            $params[':nazev_knihy'] = '%' . $nazev_knihy . '%';
        }
        
        if (!empty($isbn)) {
            $sql .= " AND isbn LIKE :isbn";
            $params[':isbn'] = '%' . $isbn . '%';
        }
        
        $sql .= " ORDER BY prijmeni_autora, jmeno_autora, nazev_knihy";
        
        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            $vysledky = $stmt->fetchAll();
        } catch (PDOException $e) {
            echo '<div class="error">Chyba při vyhledávání: ' . $e->getMessage() . '</div>';
        }
    }
}
?>

<h1>Vyhledat knihu</h1>

<form method="POST" action="vyhledat.php">
    <div class="form-group">
        <label for="prijmeni_autora">Příjmení autora:</label>
        <input type="text" id="prijmeni_autora" name="prijmeni_autora" value="<?php echo htmlspecialchars($_POST['prijmeni_autora'] ?? ''); ?>">
    </div>
    
    <div class="form-group">
        <label for="jmeno_autora">Křestní jméno autora:</label>
        <input type="text" id="jmeno_autora" name="jmeno_autora" value="<?php echo htmlspecialchars($_POST['jmeno_autora'] ?? ''); ?>">
    </div>
    
    <div class="form-group">
        <label for="nazev_knihy">Název knihy:</label>
        <input type="text" id="nazev_knihy" name="nazev_knihy" value="<?php echo htmlspecialchars($_POST['nazev_knihy'] ?? ''); ?>">
    </div>
    
    <div class="form-group">
        <label for="isbn">ISBN:</label>
        <input type="text" id="isbn" name="isbn" value="<?php echo htmlspecialchars($_POST['isbn'] ?? ''); ?>">
    </div>
    
    <button type="submit">Vyhledat</button>
</form>

<?php if ($hledano): ?>
    <h2 style="margin-top: 30px;">Výsledky vyhledávání</h2>
    
    <?php if (count($vysledky) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>ISBN</th>
                    <th>Autor</th>
                    <th>Název knihy</th>
                    <th>Popis</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($vysledky as $kniha): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($kniha['isbn']); ?></td>
                        <td><?php echo htmlspecialchars($kniha['jmeno_autora'] . ' ' . $kniha['prijmeni_autora']); ?></td>
                        <td><?php echo htmlspecialchars($kniha['nazev_knihy']); ?></td>
                        <td><?php echo htmlspecialchars(substr($kniha['popis'], 0, 100)) . (strlen($kniha['popis']) > 100 ? '...' : ''); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p class="no-results">Nebyly nalezeny žádné knihy odpovídající zadaným kritériím.</p>
    <?php endif; ?>
<?php endif; ?>

</div>
</body>
</html>