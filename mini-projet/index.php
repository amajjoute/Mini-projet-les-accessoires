<?php
    require_once __DIR__ . '/fonctions.php';
    require_once __DIR__ . '/../database/db.php';

    $stmt = db()->query("
        SELECT * FROM accessoires
    ");

    $showInfoTables = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <title>les accessoires</title>
</head>
<body>
    <h1>Accessoires Table</h1>
    <table>
        <thead>
            <tr>
                <th>|    NOM</th>
                <th>    |   PRIX EN MAD    |</th>
                <th>STOCK    |</th>
            </tr><br>
        </thead>
        <tbody>
            <?php foreach($showInfoTables as $showInfoTable): ?>
                <tr>
                    <td>|    <?= (string) e($showInfoTable['nom']) ?></td>
                    <td>    |   <?= (string) e($showInfoTable['prix_jour'] / 100) ?>     |</td>
                    <?php if (!empty($showInfoTable['stock'])): ?>
                        <td><?= (string) e($showInfoTable['stock']) ?>     |</td>
                    <?php else: ?>
                        <td>Rupture     |</td></td>
                    <?php endif; ?>
                </tr><br>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>