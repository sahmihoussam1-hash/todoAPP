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

    // Ajouter ou modifier
    $titre = trim($_POST['titre'] ?? '');
    $priorite = $_POST['priorite'] ?? '';

    if ($titre === '' || mb_strlen($titre) > 100) {
        $erreur = 'Le titre doit contenir de 1 à 100 caractères.';
    } elseif (!in_array($priorite, $priorites, true)) {
        $erreur = 'Priorité invalide.';
    } else {
        if ($action === 'modifier' && $id) {
            $stmt = $pdo->prepare('UPDATE taches SET titre = ?, priorite = ? WHERE id = ?');
            $stmt->execute([$titre, $priorite, $id]);
        } else {
            $stmt = $pdo->prepare('INSERT INTO taches (titre, priorite) VALUES (?, ?)');
            $stmt->execute([$titre, $priorite]);
        }
        header('Location: index.php');
        exit;
    }
}

// Tâche en cours de modification
$edit = null;
$idEdit = filter_input(INPUT_GET, 'modifier', FILTER_VALIDATE_INT);
if ($idEdit) {
    $stmt = $pdo->prepare('SELECT * FROM taches WHERE id = ?');
    $stmt->execute([$idEdit]);
    $edit = $stmt->fetch() ?: null;
}

// Filtre (liste blanche)
$filtre = $_GET['filtre'] ?? 'toutes';
$sql = 'SELECT * FROM taches';
if ($filtre === 'en_cours') {
    $sql .= ' WHERE terminee = 0';
} elseif ($filtre === 'terminees') {
    $sql .= ' WHERE terminee = 1';
}
$taches = $pdo->query($sql . ' ORDER BY id DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ma to-do list</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <h1>Ma to-do list</h1>
    <p><?= htmlspecialchars($erreur) ?></p>

    <form method="post">
        <input type="hidden" name="action" value="<?= $edit ? 'modifier' : 'ajouter' ?>">
        <input type="hidden" name="id" value="<?= $edit ? (int) $edit['id'] : '' ?>">
        <input type="text" name="titre" placeholder="Nouvelle tâche" maxlength="100" required
            value="<?= htmlspecialchars($edit['titre'] ?? '') ?>">
        <select name="priorite">
            <?php foreach ($priorites as $p): ?>
                <option value="<?= $p ?>" <?= ($edit['priorite'] ?? '') === $p ? 'selected' : '' ?>><?= ucfirst($p) ?></option>
            <?php endforeach; ?>
        </select>
        <button><?= $edit ? 'Enregistrer' : 'Ajouter' ?></button>
        <?php if ($edit): ?>
            <a href="index.php">Annuler</a>
        <?php endif; ?>
    </form>

    <p>
        <a href="index.php">Toutes</a> |
        <a href="index.php?filtre=en_cours">En cours</a> |
        <a href="index.php?filtre=terminees">Terminées</a>
    </p>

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

                <a href="index.php?modifier=<?= (int) $t['id'] ?>">Modifier</a>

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