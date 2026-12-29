<?php
session_start();
require __DIR__ . '/db.php';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrfToken = $_SESSION['csrf_token'];

$priorites = ['basse', 'moyenne', 'haute'];
$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postedToken = $_POST['csrf_token'] ?? '';

    if (!hash_equals($_SESSION['csrf_token'], $postedToken)) {
        $erreur = 'Action refusée (jeton CSRF invalide).';
    } else {
        $action = $_POST['action'] ?? 'ajouter';
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        if ($action === 'terminer') {
            if ($id && $id > 0) {
                $stmt = $pdo->prepare('UPDATE taches SET terminee = 1 WHERE id = ?');
                $stmt->execute([$id]);
            }
            header('Location: index.php');
            exit;
        }

        if ($action === 'supprimer') {
            if ($id && $id > 0) {
                $stmt = $pdo->prepare('DELETE FROM taches WHERE id = ?');
                $stmt->execute([$id]);
            }
            header('Location: index.php');
            exit;
        }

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
}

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

    <?php if ($erreur !== ''): ?>
        <p style="color: red;"><?= htmlspecialchars($erreur) ?></p>
    <?php endif; ?>

    <form method="post">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
        <input type="hidden" name="action" value="ajouter">
        <input type="text" name="titre" placeholder="Nouvelle tâche" maxlength="100" required>
        <select name="priorite">
            <?php foreach ($priorites as $p): ?>
                <option value="<?= htmlspecialchars($p) ?>"><?= htmlspecialchars(ucfirst($p)) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Ajouter</button>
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
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                        <input type="hidden" name="action" value="terminer">
                        <input type="hidden" name="id" value="<?= (int) $t['id'] ?>">
                        <button type="submit">Terminer</button>
                    </form>
                <?php endif; ?>

                <form method="post" style="display:inline" onsubmit="return confirm('Supprimer cette tâche ?')">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken) ?>">
                    <input type="hidden" name="action" value="supprimer">
                    <input type="hidden" name="id" value="<?= (int) $t['id'] ?>">
                    <button type="submit">Supprimer</button>
                </form>
            </li>
        <?php endforeach; ?>
    </ul>
</body>

</html>