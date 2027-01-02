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

// Icônes Font Awesome Free (licence CC BY 4.0, fontawesome.com)
function icone(string $nom): string
{
    $icones = [
        'check' => ['0 0 448 512', 'M434.8 70.1c14.3 10.4 17.5 30.4 7.1 44.7l-256 352c-5.5 7.6-14 12.3-23.4 13.1s-18.5-2.7-25.1-9.3l-128-128c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0l101.5 101.5 234-321.7c10.4-14.3 30.4-17.5 44.7-7.1z'],
        'retour' => ['0 0 512 512', 'M24 192l144 0c9.7 0 18.5-5.8 22.2-14.8s1.7-19.3-5.2-26.2l-46.7-46.7c75.3-58.6 184.3-53.3 253.5 15.9 75 75 75 196.5 0 271.5s-196.5 75-271.5 0c-10.2-10.2-19-21.3-26.4-33-9.5-14.9-29.3-19.3-44.2-9.8s-19.3 29.3-9.8 44.2C49.7 408.7 61.4 423.5 75 437 175 537 337 537 437 437S537 175 437 75C342.8-19.3 193.3-24.7 92.7 58.8L41 7C34.1 .2 23.8-1.9 14.8 1.8S0 14.3 0 24L0 168c0 13.3 10.7 24 24 24z'],
        'crayon' => ['0 0 512 512', 'M352.9 21.2L308 66.1 445.9 204 490.8 159.1C504.4 145.6 512 127.2 512 108s-7.6-37.6-21.2-51.1L455.1 21.2C441.6 7.6 423.2 0 404 0s-37.6 7.6-51.1 21.2zM274.1 100L58.9 315.1c-10.7 10.7-18.5 24.1-22.6 38.7L.9 481.6c-2.3 8.3 0 17.3 6.2 23.4s15.1 8.5 23.4 6.2l127.8-35.5c14.6-4.1 27.9-11.8 38.7-22.6L412 237.9 274.1 100z'],
        'corbeille' => ['0 0 448 512', 'M136.7 5.9C141.1-7.2 153.3-16 167.1-16l113.9 0c13.8 0 26 8.8 30.4 21.9L320 32 416 32c17.7 0 32 14.3 32 32s-14.3 32-32 32L32 96C14.3 96 0 81.7 0 64S14.3 32 32 32l96 0 8.7-26.1zM32 144l384 0 0 304c0 35.3-28.7 64-64 64L96 512c-35.3 0-64-28.7-64-64l0-304zm88 64c-13.3 0-24 10.7-24 24l0 192c0 13.3 10.7 24 24 24s24-10.7 24-24l0-192c0-13.3-10.7-24-24-24zm104 0c-13.3 0-24 10.7-24 24l0 192c0 13.3 10.7 24 24 24s24-10.7 24-24l0-192c0-13.3-10.7-24-24-24zm104 0c-13.3 0-24 10.7-24 24l0 192c0 13.3 10.7 24 24 24s24-10.7 24-24l0-192c0-13.3-10.7-24-24-24z'],
        'plus' => ['0 0 448 512', 'M256 64c0-17.7-14.3-32-32-32s-32 14.3-32 32l0 160-160 0c-17.7 0-32 14.3-32 32s14.3 32 32 32l160 0 0 160c0 17.7 14.3 32 32 32s32-14.3 32-32l0-160 160 0c17.7 0 32-14.3 32-32s-14.3-32-32-32l-160 0 0-160z'],
        'lune' => ['0 0 512 512', 'M256 0C114.6 0 0 114.6 0 256S114.6 512 256 512c68.8 0 131.3-27.2 177.3-71.4 7.3-7 9.4-17.9 5.3-27.1s-13.7-14.9-23.8-14.1c-4.9 .4-9.8 .6-14.8 .6-101.6 0-184-82.4-184-184 0-72.1 41.5-134.6 102.1-164.8 9.1-4.5 14.3-14.3 13.1-24.4S322.6 8.5 312.7 6.3C294.4 2.2 275.4 0 256 0z'],
        'liste' => ['0 0 512 512', 'M133.8 36.3c10.9 7.6 13.5 22.6 5.9 33.4l-56 80c-4.1 5.8-10.5 9.5-17.6 10.1S52 158 47 153L7 113C-2.3 103.6-2.3 88.4 7 79S31.6 69.7 41 79l19.8 19.8 39.6-56.6c7.6-10.9 22.6-13.5 33.4-5.9zm0 160c10.9 7.6 13.5 22.6 5.9 33.4l-56 80c-4.1 5.8-10.5 9.5-17.6 10.1S52 318 47 313L7 273c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l19.8 19.8 39.6-56.6c7.6-10.9 22.6-13.5 33.4-5.9zM224 96c0-17.7 14.3-32 32-32l224 0c17.7 0 32 14.3 32 32s-14.3 32-32 32l-224 0c-17.7 0-32-14.3-32-32zm0 160c0-17.7 14.3-32 32-32l224 0c17.7 0 32 14.3 32 32s-14.3 32-32 32l-224 0c-17.7 0-32-14.3-32-32zM160 416c0-17.7 14.3-32 32-32l288 0c17.7 0 32 14.3 32 32s-14.3 32-32 32l-288 0c-17.7 0-32-14.3-32-32zM64 376a40 40 0 1 1 0 80 40 40 0 1 1 0-80z'],
    ];
    [$vue, $trace] = $icones[$nom];
    return '<svg class="icone" viewBox="' . $vue . '" aria-hidden="true"><path d="' . $trace . '"/></svg>';
}

// Routine quotidienne : modifiez cette liste pour ajouter une habitude
$habitudes = ['creatine' => 'Créatine (5 g)', 'sport' => 'Salle de sport'];
// Programme de la salle : 1 = lundi … 7 = dimanche. Modifiez les exercices ici.
$programme = [
    1 => ['nom' => 'Push day', 'court' => 'Push', 'exercices' => ['Développé couché · 4 × 8-10', 'Développé incliné haltères · 3 × 10', 'Développé militaire · 3 × 10', 'Élévations latérales · 3 × 12-15', 'Extensions triceps à la poulie · 3 × 12']],
    3 => ['nom' => 'Pull day', 'court' => 'Pull', 'exercices' => ['Tractions ou tirage vertical · 4 × 8-10', 'Rowing barre · 3 × 10', 'Rowing assis à la poulie · 3 × 12', 'Face pull · 3 × 15', 'Curl biceps · 3 × 12']],
    5 => ['nom' => 'Legs day', 'court' => 'Legs', 'exercices' => ['Squat · 4 × 8-10', 'Presse à cuisses · 3 × 12', 'Soulevé de terre roumain · 3 × 10', 'Leg curl · 3 × 12', 'Mollets debout · 4 × 15']],
    6 => ['nom' => 'Shoulders + Arms day', 'court' => 'Épaules', 'exercices' => ['Développé épaules haltères · 4 × 10', 'Élévations latérales · 4 × 15', 'Oiseau (arrière d’épaule) · 3 × 15', 'Curl marteau · 3 × 12', 'Barre au front · 3 × 12']],
];
$dureeSeance = 45; // minutes
$joursSemaine = [1 => 'Lundi', 2 => 'Mardi', 3 => 'Mercredi', 4 => 'Jeudi', 5 => 'Vendredi', 6 => 'Samedi', 7 => 'Dimanche'];

$pdo->exec('CREATE TABLE IF NOT EXISTS routine (
    habitude VARCHAR(30) NOT NULL,
    jour DATE NOT NULL,
    PRIMARY KEY (habitude, jour)
)');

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

    if ($action === 'routine') {
        $habitude = $_POST['habitude'] ?? '';
        if (isset($habitudes[$habitude])) {
            $stmt = $pdo->prepare('DELETE FROM routine WHERE habitude = ? AND jour = CURDATE()');
            $stmt->execute([$habitude]);
            if ($stmt->rowCount() === 0) {
                $pdo->prepare('INSERT INTO routine (habitude, jour) VALUES (?, CURDATE())')->execute([$habitude]);
            }
        }
        header('Location: ' . $redirectUrl);
        exit;
    }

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
$aujourdhui = new DateTimeImmutable($pdo->query('SELECT CURDATE()')->fetchColumn());
$routine = [];
$stmt = $pdo->prepare('SELECT jour FROM routine WHERE habitude = ?');
foreach ($habitudes as $cle => $nom) {
    $stmt->execute([$cle]);
    $jours = array_flip($stmt->fetchAll(PDO::FETCH_COLUMN));
    $fait = fn(DateTimeImmutable $d): bool => isset($jours[$d->format('Y-m-d')]);

    $semaine = [];
    for ($i = 6; $i >= 0; $i--) {
        $d = $aujourdhui->modify("-$i days");
        $semaine[] = ['date' => $d->format('d/m'), 'fait' => $fait($d)];
    }

    // Série : on remonte le temps ; pour la salle, les jours de repos sont ignorés
    $debut = $jours ? min(array_keys($jours)) : null;
    $serie = 0;
    for ($d = $aujourdhui; $debut !== null && $d->format('Y-m-d') >= $debut; $d = $d->modify('-1 day')) {
        if ($cle === 'sport' && !isset($programme[(int) $d->format('N')])) {
            continue;
        }
        if ($fait($d)) {
            $serie++;
        } elseif ($d != $aujourdhui) {
            break;
        }
    }

    // Séances de la semaine en cours (lundi à dimanche)
    $lundi = $aujourdhui->modify('-' . ($aujourdhui->format('N') - 1) . ' days');
    $cetteSemaine = 0;
    for ($i = 0; $i < 7; $i++) {
        $cetteSemaine += (int) $fait($lundi->modify("+$i days"));
    }

    $routine[$cle] = ['nom' => $nom, 'fait' => $fait($aujourdhui), 'semaine' => $semaine, 'serie' => $serie, 'cetteSemaine' => $cetteSemaine,
        'total' => count(array_filter(array_column($semaine, 'fait')))];
}

$seanceDuJour = $programme[(int) $aujourdhui->format('N')] ?? null;

// Calendrier du mois en cours
$nomsMois = [1 => 'Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'];
$premierJour = $aujourdhui->modify('first day of this month');
$stmt = $pdo->prepare('SELECT habitude, jour FROM routine WHERE jour BETWEEN ? AND ?');
$stmt->execute([$premierJour->format('Y-m-d'), $aujourdhui->format('Y-m-d')]);
$faits = [];
foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $ligne) {
    $faits[$ligne['jour']][$ligne['habitude']] = true;
}
$calendrier = [];
$bilan = ['sport' => 0, 'creatine' => 0];
for ($d = $premierJour; $d->format('m') === $premierJour->format('m'); $d = $d->modify('+1 day')) {
    $cleJour = $d->format('Y-m-d');
    $sport = isset($faits[$cleJour]['sport']);
    $creatine = isset($faits[$cleJour]['creatine']);
    $bilan['sport'] += (int) $sport;
    $bilan['creatine'] += (int) $creatine;
    $calendrier[] = [
        'numero' => (int) $d->format('j'),
        'sport' => $sport,
        'creatine' => $creatine,
        'seance' => $programme[(int) $d->format('N')]['court'] ?? ($sport ? 'Sport' : null),
        'aujourdhui' => $d == $aujourdhui,
        'futur' => $d > $aujourdhui,
    ];
}
$seancesPrevues = count(array_filter($calendrier, fn($j) => isset($programme[(int) $premierJour->modify('+' . ($j['numero'] - 1) . ' days')->format('N')])));

$nbTotal = (int) $pdo->query('SELECT COUNT(*) FROM taches')->fetchColumn();
$nbFaites = $nbTotal - $nbRestantes;
$progression = $nbTotal > 0 ? (int) round($nbFaites * 100 / $nbTotal) : 0;
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tracker</title>
    <link rel="manifest" href="manifest.json">
    <link rel="icon" type="image/png" href="icone-192.png">
    <meta name="theme-color" content="#4f46e5">
    <link rel="stylesheet" href="style.css?v=9">
    <script>
        // Appliqué avant l'affichage pour éviter un flash blanc en mode sombre
        let theme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'sombre' : 'clair';
        try { theme = localStorage.getItem('theme') || theme; } catch (e) {}
        document.documentElement.dataset.theme = theme;
    </script>
</head>

<body>
    <main class="app">
        <header>
            <div class="marque">
                <span class="logo"><?= icone('liste') ?></span>
                <div>
                    <h1 id="salut">Bonjour Houssam</h1>
                    <p>Tracker · <?= $nbRestantes ?> tâche(s) à faire</p>
                </div>
            </div>
            <strong class="heure-fixe" id="heure-fixe" aria-hidden="true">--:--</strong>
            <button type="button" class="btn-icone" id="theme" title="Mode clair / sombre" aria-label="Mode clair ou sombre"><?= icone('lune') ?></button>
        </header>

        <section class="jour">
            <div>
                <strong id="heure">--:--</strong>
                <span id="date"></span>
            </div>
            <div class="meteo">
                <strong id="temperature">--°</strong>
                <span id="ciel">Chargement de la météo…</span>
                <span id="details"></span>
                <a href="https://open-meteo.com/" target="_blank" rel="noopener">Données météo : Open-Meteo.com</a>
            </div>
        </section>

        <section class="stats">
            <div class="stat"><strong><?= $nbTotal ?></strong><span>Total</span></div>
            <div class="stat"><strong><?= $nbRestantes ?></strong><span>En cours</span></div>
            <div class="stat"><strong><?= $nbFaites ?></strong><span>Terminées</span></div>
        </section>

        <section class="routine">
            <h2>Routine du jour</h2>
            <?php foreach ($routine as $cle => $h): ?>
                <div class="habitude">
                    <form method="post">
                        <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
                        <input type="hidden" name="action" value="routine">
                        <input type="hidden" name="habitude" value="<?= e($cle) ?>">
                        <button class="case<?= $h['fait'] ? ' cochee' : '' ?>" aria-pressed="<?= $h['fait'] ? 'true' : 'false' ?>" aria-label="<?= e($h['nom']) ?>"><?= icone('check') ?></button>
                    </form>
                    <div class="habitude-texte">
                        <strong><?= e($h['nom']) ?></strong>
                        <?php if ($cle === 'sport'): ?>
                            <span><?= $h['fait'] ? 'Séance faite' : ($seanceDuJour ? e($seanceDuJour['nom']) . ' à faire' : 'Repos aujourd’hui') ?> · <?= $h['cetteSemaine'] ?>/<?= count($programme) ?> cette semaine · <?= $h['serie'] ?> séance(s) d’affilée</span>
                        <?php else: ?>
                            <span><?= $h['fait'] ? 'Fait aujourd’hui' : 'Pas encore fait' ?> · <?= $h['serie'] ?> j d’affilée · <?= $h['total'] ?>/7</span>
                        <?php endif; ?>
                    </div>
                    <div class="semaine">
                        <?php foreach ($h['semaine'] as $j): ?>
                            <i class="<?= $j['fait'] ? 'oui' : '' ?>" title="<?= e($j['date']) ?>"></i>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </section>

        <details class="carte programme"<?= $seanceDuJour ? ' open' : '' ?>>
            <summary><?= $seanceDuJour ? 'Aujourd’hui : ' . e($seanceDuJour['nom']) . ' · ' . $dureeSeance . ' min' : 'Aujourd’hui : repos' ?></summary>
            <?php if ($seanceDuJour): ?>
                <ol>
                    <?php foreach ($seanceDuJour['exercices'] as $exercice): ?>
                        <li><?= e($exercice) ?></li>
                    <?php endforeach; ?>
                </ol>
            <?php endif; ?>
            <div class="plan">
                <?php foreach ($programme as $numero => $seance): ?>
                    <span class="<?= $numero === (int) $aujourdhui->format('N') ? 'actif' : '' ?>"><b><?= $joursSemaine[$numero] ?></b><?= e($seance['nom']) ?><em><?= $dureeSeance ?> min</em></span>
                <?php endforeach; ?>
            </div>
        </details>

        <section class="focus">
            <div>
                <span class="libelle" id="etat">Durée de la séance · 45 min</span>
                <strong id="chrono">45:00</strong>
            </div>
            <div class="focus-boutons">
                <button type="button" class="btn principal" id="demarrer">Démarrer</button>
                <button type="button" class="btn" id="reinitialiser">Réinitialiser</button>
            </div>
        </section>

        <div class="progression">
            <div class="barre"><div style="width: <?= $progression ?>%"></div></div>
            <span><?= $progression ?> %</span>
        </div>

        <?php if ($flash !== ''): ?>
            <p class="message info"><?= e($flash) ?></p>
        <?php endif; ?>

        <?php if ($erreur !== ''): ?>
            <p class="message erreur"><?= e($erreur) ?></p>
        <?php endif; ?>

        <form method="post" class="ajout">
            <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
            <input type="hidden" name="action" value="<?= $edit ? 'modifier' : 'ajouter' ?>">
            <input type="hidden" name="id" value="<?= $edit ? (int) $edit['id'] : '' ?>">
            <input type="text" name="titre" aria-label="Titre de la tâche" placeholder="Que devez-vous faire ?" maxlength="100" required
                value="<?= e($edit['titre'] ?? '') ?>">
            <select name="priorite" aria-label="Priorité">
                <?php $prioriteCourante = $edit['priorite'] ?? 'moyenne'; ?>
                <?php foreach ($priorites as $p): ?>
                    <option value="<?= e($p) ?>" <?= $prioriteCourante === $p ? 'selected' : '' ?>>
                        <?= e(ucfirst($p)) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button class="btn principal"><?= $edit ? icone('check') . ' Enregistrer' : icone('plus') . ' Ajouter' ?></button>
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
            <p class="vide">Aucune tâche ici pour le moment.</p>
        <?php endif; ?>

        <ul>
            <?php foreach ($taches as $t): ?>
                <li class="p-<?= e((string) $t['priorite']) ?><?= $t['terminee'] ? ' faite' : '' ?>">
                    <span class="titre"><?= e((string) $t['titre']) ?></span>
                    <span class="badge <?= e((string) $t['priorite']) ?>"><?= e((string) $t['priorite']) ?></span>

                    
                    <div class="actions">
                        <form method="post">
                            <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
                            <input type="hidden" name="action" value="basculer">
                            <input type="hidden" name="id" value="<?= (int) $t['id'] ?>">
                            <button class="btn-icone vert" title="<?= $t['terminee'] ? 'Remettre en cours' : 'Terminer' ?>">
                                <?= icone($t['terminee'] ? 'retour' : 'check') ?>
                            </button>
                        </form>

                        <a href="index.php?modifier=<?= (int) $t['id'] ?><?= $filtre !== 'toutes' ? '&amp;filtre=' . urlencode($filtre) : '' ?>" class="btn-icone" title="Modifier" aria-label="Modifier"><?= icone('crayon') ?></a>

                        <form method="post" onsubmit="return confirm('Supprimer cette tâche ?')">
                            <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
                            <input type="hidden" name="action" value="supprimer">
                            <input type="hidden" name="id" value="<?= (int) $t['id'] ?>">
                            <button class="btn-icone rouge" title="Supprimer" aria-label="Supprimer"><?= icone('corbeille') ?></button>
                        </form>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>

        <section class="carte activite">
            <div class="activite-titre">
                <h2><?= $nomsMois[(int) $premierJour->format('n')] . ' ' . $premierJour->format('Y') ?></h2>
                <p><span><b><?= $bilan['sport'] ?></b>/<?= $seancesPrevues ?> séances</span><span><b><?= $bilan['creatine'] ?></b>/<?= count($calendrier) ?> créatine</span></p>
            </div>
            <div class="calendrier">
                <?php foreach (['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim'] as $nomJour): ?>
                    <span class="entete"><?= $nomJour ?></span>
                <?php endforeach; ?>
                <?php for ($vide = 1; $vide < (int) $premierJour->format('N'); $vide++): ?>
                    <span></span>
                <?php endfor; ?>
                <?php foreach ($calendrier as $j): ?>
                    <div class="date<?= $j['sport'] && $j['creatine'] ? ' complet' : '' ?><?= $j['aujourdhui'] ? ' aujourdhui' : '' ?><?= $j['futur'] ? ' futur' : '' ?>">
                        <div class="date-haut">
                            <b><?= $j['numero'] ?></b>
                            <?php if ($j['creatine']): ?><i class="point" title="Créatine prise"></i><?php endif; ?>
                        </div>
                        <?php if ($j['seance']): ?>
                            <span class="seance<?= $j['sport'] ? ' faite-seance' : '' ?>"><?= e($j['seance']) ?></span>
                            <small><?= $dureeSeance ?> min</small>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
            <p class="legende"><span><i class="point"></i>Créatine</span><span><i class="carre plein"></i>Séance faite</span><span><i class="carre contour"></i>Séance prévue</span></p>
        </section>
    </main>
    <script>
        document.getElementById('theme').addEventListener('click', () => {
            const racine = document.documentElement;
            racine.dataset.theme = racine.dataset.theme === 'sombre' ? 'clair' : 'sombre';
            try { localStorage.setItem('theme', racine.dataset.theme); } catch (e) {}
        });
    </script>
    <script>
        // Date et heure (horloge du PC)
        function horloge() {
            const maintenant = new Date();
            document.getElementById('heure').textContent =
                maintenant.toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit' });
            document.getElementById('heure-fixe').textContent = document.getElementById('heure').textContent;
            document.getElementById('date').textContent =
                maintenant.toLocaleDateString('fr-FR', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
        }
        horloge();
        setInterval(horloge, 1000);

        // Météo : Nador par défaut, ou votre position si vous l'autorisez
        const NADOR = { latitude: 35.17, longitude: -2.93, nom: 'Nador' };
        let lieu = NADOR;

        function decrire(code) {
            if (code === 0) return 'Ciel dégagé';
            if (code <= 2) return 'Peu nuageux';
            if (code === 3) return 'Couvert';
            if (code === 45 || code === 48) return 'Brouillard';
            if (code <= 57) return 'Bruine';
            if (code <= 67) return 'Pluie';
            if (code <= 77) return 'Neige';
            if (code <= 82) return 'Averses';
            if (code <= 86) return 'Averses de neige';
            return 'Orage';
        }

        async function meteo() {
            const url = 'https://api.open-meteo.com/v1/forecast'
                + `?latitude=${lieu.latitude}&longitude=${lieu.longitude}`
                + '&current=temperature_2m,weather_code,wind_speed_10m'
                + '&daily=temperature_2m_max,temperature_2m_min&forecast_days=1&timezone=auto';
            try {
                const reponse = await fetch(url);
                if (!reponse.ok) throw new Error(reponse.status);
                const { current, daily } = await reponse.json();
                document.getElementById('temperature').textContent = Math.round(current.temperature_2m) + '°C';
                document.getElementById('ciel').textContent = `${decrire(current.weather_code)} · ${lieu.nom}`;
                document.getElementById('details').textContent =
                    `Min ${Math.round(daily.temperature_2m_min[0])}° · Max ${Math.round(daily.temperature_2m_max[0])}° · Vent ${Math.round(current.wind_speed_10m)} km/h`;
            } catch (e) {
                document.getElementById('ciel').textContent = 'Météo indisponible (vérifiez Internet)';
            }
        }

        meteo();
        setInterval(meteo, 15 * 60 * 1000);
        navigator.geolocation?.getCurrentPosition(({ coords }) => {
            lieu = { latitude: coords.latitude.toFixed(2), longitude: coords.longitude.toFixed(2), nom: 'Ma position' };
            meteo();
        });
    </script>
    <script>
        // Message selon l'heure
        function saluer() {
            const h = new Date().getHours();
            document.getElementById('salut').textContent = (h >= 5 && h < 18 ? 'Bonjour' : 'Bonsoir') + ' Houssam';
        }
        saluer();
        setInterval(saluer, 60 * 1000);

        // Minuteur de séance (45 minutes) : l'état est gardé quand la page se recharge
        const DUREE = <?= $dureeSeance ?> * 60 * 1000;
        let minuteur = { fin: null, reste: DUREE };
        try { minuteur = JSON.parse(localStorage.getItem('seance')) || minuteur; } catch (e) {}

        const chrono = document.getElementById('chrono');
        const etat = document.getElementById('etat');
        const demarrer = document.getElementById('demarrer');

        function sauver() {
            try { localStorage.setItem('seance', JSON.stringify(minuteur)); } catch (e) {}
        }

        function bip() {
            try {
                const audio = new AudioContext();
                const son = audio.createOscillator();
                son.connect(audio.destination);
                son.start();
                son.stop(audio.currentTime + 0.6);
            } catch (e) {}
        }

        function afficher() {
            let reste = minuteur.fin ? minuteur.fin - Date.now() : minuteur.reste;
            if (reste <= 0) {
                minuteur = { fin: null, reste: 0 };
                sauver();
                bip();
                reste = 0;
            }
            const secondes = Math.ceil(reste / 1000);
            const texte = String(Math.floor(secondes / 60)).padStart(2, '0') + ':' + String(secondes % 60).padStart(2, '0');
            chrono.textContent = texte;
            document.title = minuteur.fin ? texte + ' · Tracker' : 'Tracker';
            demarrer.textContent = minuteur.fin ? 'Pause' : (reste > 0 && reste < DUREE ? 'Reprendre' : 'Démarrer');
            etat.textContent = reste === 0 ? 'Séance terminée, bravo !' : 'Durée de la séance · 45 min';
        }

        demarrer.addEventListener('click', () => {
            if (minuteur.fin) {
                minuteur = { fin: null, reste: Math.max(0, minuteur.fin - Date.now()) };
            } else {
                minuteur = { fin: Date.now() + (minuteur.reste || DUREE), reste: 0 };
            }
            sauver();
            afficher();
        });
        document.getElementById('reinitialiser').addEventListener('click', () => {
            minuteur = { fin: null, reste: DUREE };
            sauver();
            afficher();
        });
        afficher();
        setInterval(afficher, 500);
    </script>
</body>

</html>
