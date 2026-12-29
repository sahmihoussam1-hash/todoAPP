<?php
require __DIR__ . '/db.php';

$priorites = ['basse', 'moyenne', 'haute'];
$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? 'ajouter';
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

    // Terminer une tâche
    if ($action === 'terminer') {
        if ($id) {
            $stmt = $pdo->prepare('UPDATE taches SET terminee = 1 WHERE id = ?');
            $stmt->execute([$id]);
        }
        header('Location: index.php');
        exit;
    }

    // Supprimer une tâche
    if ($action === 'supprimer') {
        if ($id) {
            $stmt = $pdo->prepare('DELETE FROM taches WHERE id = ?');
            $stmt->execute([$id]);
        }
        header('Location: index.php');
        exit;
    }

    // Ajouter une tâche
    $titre = trim($_POST['titre'] ?? '');
    $priorite = $_POST['priorite'] ?? '';

    if ($titre === '' || mb_strlen($titre) > 100) {
        $erreur = 'Le titre doit contenir de 1 à 100 caractères.';
    } elseif (!in_array($priorite, $priorites, true)) {
        $erreur = 'Priorité invalide.';
    } else {
        $stmt = $pdo->prepare('INSERT INTO taches (titre, priorite) VALUES (?, ?)');
        $stmt->execute([$titre, $priorite]);
        header('Location: index.php');
        exit;
    }
}

// Lire les tâches
$taches = $pdo->query('SELECT * FROM taches ORDER BY id DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Ma to-do list</title>
</head>

<body>
    <h1>Ma to-do list</h1>
    <p><?= htmlspecialchars($erreur) ?></p>

    <form method="post">
        <input type="text" name="titre" placeholder="Nouvelle tâche" maxlength="100" required>
        <select name="priorite">
            <?php foreach ($priorites as $p): ?>
                <option value="<?= $p ?>"><?= ucfirst($p) ?></option>
            <?php endforeach; ?>
        </select>
        <button>Ajouter</button>
    </form>

    <ul>
        <?php foreach ($taches as $t): ?>
            <li>
                <?php if ($t['terminee']): ?>
                    <s><?= htmlspecialchars($t['titre']) ?></s>
                <?php else: ?>
                    <?= htmlspecialchars($t['titre']) ?>
                <?php endif; ?>
                (<?= htmlspecialchars($t['priorite']) ?>)

                <?php if (!$t['terminee']): ?>
                    <form method="post" style="display:inline">
                        <input type="hidden" name="action" value="terminer">
                        <input type="hidden" name="id" value="<?= (int) $t['id'] ?>">
                        <button>Terminer</button>
                    </form>
                <?php endif; ?>

                <form method="post" style="display:inline" onsubmit="return confirm('Supprimer cette tâche ?')">
                    <input type="hidden" name="action" value="supprimer">
                    <input type="hidden" name="id" value="<?= (int) $t['id'] ?>">
                    <button>Supprimer</button>
                </form>
            </li>
        <?php endforeach; ?>
    </ul>
</body>

</html>