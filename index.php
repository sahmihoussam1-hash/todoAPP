<?php
session_start();
require __DIR__ . '/db.php';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$priorites = ['basse', 'moyenne', 'haute'];
$filtresAutorises = ['toutes', 'en_cours', 'terminees'];
$filtre = in_array($_GET['filtre'] ?? '', $filtresAutorises, true) ? $_GET['filtre'] : 'toutes';

$erreur = '';
$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'], $token)) {
        http_response_code(403);
        exit('Requête invalide (CSRF).');
    }

    $action = $_POST['action'] ?? 'ajouter';
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $redirectUrl = $filtre === 'toutes' ? 'index.php' : 'index.php?filtre=' . urlencode($filtre);

    if ($action === 'basculer') {
        if ($id) {
            $stmt = $pdo->prepare('UPDATE taches SET terminee = IF(terminee = 1, 0, 1) WHERE id = ?');
            $stmt->execute([$id]);
            $_SESSION['flash'] = 'Statut de la tâche mis à jour.';
        }
        header('Location: ' . $redirectUrl);
        exit;
    }

    if ($action === 'supprimer') {
        if ($id) {
            $stmt = $pdo->prepare('DELETE FROM taches WHERE id = ?');
            $stmt->execute([$id]);
            $_SESSION['flash'] = 'Tâche supprimée.';
        }
        header('Location: ' . $redirectUrl);
        exit;
    }

    $titre = trim($_POST['titre'] ?? '');
    $priorite = $_POST['priorite'] ?? 'moyenne';

    if ($titre === '' || mb_strlen($titre) > 100) {
        $erreur = 'Le titre doit contenir de 1 à 100 caractères.';
    } elseif (!in_array($priorite, $priorites, true)) {
        $erreur = 'Priorité invalide.';
    } else {
        if ($action === 'modifier' && $id) {
            $stmt = $pdo->prepare('UPDATE taches SET titre = ?, priorite = ? WHERE id = ?');
            $stmt->execute([$titre, $priorite, $id]);
            $_SESSION['flash'] = 'Tâche modifiée.';
        } else {
            $stmt = $pdo->prepare('INSERT INTO taches (titre, priorite) VALUES (?, ?)');
            $stmt->execute([$titre, $priorite]);
            $_SESSION['flash'] = 'Tâche ajoutée.';
        }
        header('Location: ' . $redirectUrl);
        exit;
    }
}

$edit = null;
$idEdit = filter_input(INPUT_GET, 'modifier', FILTER_VALIDATE_INT);
if ($idEdit) {
    $stmt = $pdo->prepare('SELECT * FROM taches WHERE id = ?');
    $stmt->execute([$idEdit]);
    $edit = $stmt->fetch() ?: null;
}

$sql = 'SELECT * FROM taches';
if ($filtre === 'en_cours') {
    $sql .= ' WHERE terminee = 0';
} elseif ($filtre === 'terminees') {
    $sql .= ' WHERE terminee = 1';
}
$sql .= " ORDER BY terminee ASC, FIELD(priorite, 'haute', 'moyenne', 'basse'), id DESC";
$taches = $pdo->query($sql)->fetchAll();

$nbRestantes = (int) $pdo->query('SELECT COUNT(*) FROM taches WHERE terminee = 0')->fetchColumn();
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
    <main class="carte">
        <header>
            <h1>📝 Ma to-do list</h1>
            <p><?= $nbRestantes ?> tâche(s) à faire</p>
        </header>

        <div class="contenu">
            <?php if ($flash !== ''): ?>
                <p class="info"><?= e($flash) ?></p>
            <?php endif; ?>

            <?php if ($erreur !== ''): ?>
                <p class="erreur"><?= e($erreur) ?></p>
            <?php endif; ?>

            <form method="post" class="ajout">
                <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
                <input type="hidden" name="action" value="<?= $edit ? 'modifier' : 'ajouter' ?>">
                <input type="hidden" name="id" value="<?= $edit ? (int) $edit['id'] : '' ?>">
                <input type="text" name="titre" placeholder="Que devez-vous faire ?" maxlength="100" required
                    value="<?= e($edit['titre'] ?? '') ?>">
                <select name="priorite">
                    <?php $prioriteCourante = $edit['priorite'] ?? 'moyenne'; ?>
                    <?php foreach ($priorites as $p): ?>
                        <option value="<?= e($p) ?>" <?= $prioriteCourante === $p ? 'selected' : '' ?>>
                            <?= e(ucfirst($p)) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <button class="btn principal"><?= $edit ? 'Enregistrer' : '+ Ajouter' ?></button>
                <?php if ($edit): ?>
                    <a href="<?= e($filtre === 'toutes' ? 'index.php' : 'index.php?filtre=' . urlencode($filtre)) ?>" class="btn">Annuler</a>
                <?php endif; ?>
            </form>

            <nav>
                <a href="index.php" class="<?= $filtre === 'toutes' ? 'actif' : '' ?>">Toutes</a>
                <a href="index.php?filtre=en_cours" class="<?= $filtre === 'en_cours' ? 'actif' : '' ?>">En cours</a>
                <a href="index.php?filtre=terminees" class="<?= $filtre === 'terminees' ? 'actif' : '' ?>">Terminées</a>
            </nav>

            <?php if (!$taches): ?>
                <p class="vide">Aucune tâche ici 🎉</p>
            <?php endif; ?>

            <ul>
                <?php foreach ($taches as $t): ?>
                    <li class="<?= $t['terminee'] ? 'faite' : '' ?>">
                        <span class="titre"><?= e((string) $t['titre']) ?></span>
                        <span class="badge <?= e((string) $t['priorite']) ?>"><?= e((string) $t['priorite']) ?></span>

                        <div class="actions">
                            <form method="post">
                                <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
                                <input type="hidden" name="action" value="basculer">
                                <input type="hidden" name="id" value="<?= (int) $t['id'] ?>">
                                <button class="btn vert" title="<?= $t['terminee'] ? 'Remettre en cours' : 'Terminer' ?>">
                                    <?= $t['terminee'] ? '↩' : '✔' ?>
                                </button>
                            </form>

                            <a href="index.php?modifier=<?= (int) $t['id'] ?><?= $filtre !== 'toutes' ? '&amp;filtre=' . urlencode($filtre) : '' ?>" class="btn" title="Modifier">✏️</a>

                            <form method="post" onsubmit="return confirm('Supprimer cette tâche ?')">
                                <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
                                <input type="hidden" name="action" value="supprimer">
                                <input type="hidden" name="id" value="<?= (int) $t['id'] ?>">
                                <button class="btn rouge" title="Supprimer">🗑</button>
                            </form>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </main>
</body>

</html>