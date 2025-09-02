<?php
// prehled.php
require_once 'config.php';
require_once 'menu.php';

// Zpracování mazání knihy
$zprava = '';
if (isset($_GET['smazat']) && is_numeric($_GET['smazat'])) {
    try {
        $sql = "DELETE FROM knihy WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id' => $_GET['smazat']]);
        $zprava = '<div class="success">Kniha byla úspěšně smazána!</div>';
    } catch (PDOException $e) {
        $zprava = '<div class="error">Chyba při mazání knihy: ' . $e->getMessage() . '</div>';
    }
}

try {
    $sql = "SELECT * FROM knihy ORDER BY datum_pridani DESC";
    $stmt = $pdo->query($sql);
    $knihy = $stmt->fetchAll();
} catch (PDOException $e) {
    echo '<div class="error">Chyba při načítání knih: ' . $e->getMessage() . '</div>';
    $knihy = [];
}
?>

<h1>Přehled všech knih</h1>

<?php echo $zprava; ?>

<?php if (count($knihy) > 0): ?>
    <table>
        <thead>
            <tr>
                <th>ISBN</th>
                <th>Autor</th>
                <th>Název knihy</th>
                <th>Popis</th>
                <th>Datum přidání</th>
                <th>Akce</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($knihy as $kniha): ?>
                <tr>
                    <td><?php echo htmlspecialchars($kniha['isbn']); ?></td>
                    <td><?php echo htmlspecialchars($kniha['jmeno_autora'] . ' ' . $kniha['prijmeni_autora']); ?></td>
                    <td><?php echo htmlspecialchars($kniha['nazev_knihy']); ?></td>
                    <td><?php echo htmlspecialchars(substr($kniha['popis'], 0, 100)) . (strlen($kniha['popis']) > 100 ? '...' : ''); ?></td>
                    <td><?php echo date('d.m.Y H:i', strtotime($kniha['datum_pridani'])); ?></td>
                    <td>
                        <div class="akce">
                            <a href="editovat.php?id=<?php echo $kniha['id']; ?>" class="btn-edit">Upravit</a>
                            <a href="prehled.php?smazat=<?php echo $kniha['id']; ?>" 
                               onclick="return confirm('Opravdu chcete smazat tuto knihu?');" 
                               class="btn-delete">Smazat</a>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <p class="no-results">Žádné knihy nebyly nalezeny.</p>
<?php endif; ?>

</div>
</body>
</html>