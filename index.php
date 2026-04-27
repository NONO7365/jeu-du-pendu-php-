<?php
session_start();
// Réinitialiser la session pour une nouvelle partie
if (isset($_POST['nouvelle_partie'])) {
    session_destroy();
    header("Location: index.php");
    exit();
}


$mots = ["bonjour", "programmation", "ordinateur", "clavier", "souris", "javascript", "elephant", "guitare", "aventure", "chocolat"];

// Choisir un mot aléatoire au début d'une nouvelle partie
if (!isset($_SESSION['mot_a_deviner'])) {
    $_SESSION['mot_a_deviner'] = $mots[array_rand($mots)];
    $_SESSION['lettres_trouvees'] = [];
    $_SESSION['erreurs'] = 0;
}

$mot_a_deviner = $_SESSION['mot_a_deviner'];
$lettres_trouvees = &$_SESSION['lettres_trouvees'];
$erreurs = &$_SESSION['erreurs'];

if (isset($_POST['lettre'])) {
    $lettre = strtoupper($_POST['lettre']);
    if (!in_array($lettre, $lettres_trouvees)) {
        $lettres_trouvees[] = $lettre;
        // Vérifier si la lettre est dans le mot
        if (strpos(strtoupper($mot_a_deviner), $lettre) === false) {
            $erreurs++;
        }
    }
}

// Vérifier si le joueur a gagné
$gagne = true;
for ($i = 0; $i < strlen($mot_a_deviner); $i++) {
    if (!in_array(strtoupper($mot_a_deviner[$i]), $lettres_trouvees)) {
        $gagne = false;
        break;
    }
}

$perdu = $erreurs >= 6;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>Jeu du Pendu</title>
</head>
<body>

<h1>🎯 Jeu du Pendu</h1>

<!-- Dessin de la potence -->
<svg width="200" height="250" xmlns="http://www.w3.org/2000/svg">
    <!-- Potence (toujours visible) -->
    <line x1="20" y1="230" x2="180" y2="230" stroke="#eee" stroke-width="4"/>
    <line x1="60" y1="230" x2="60" y2="20" stroke="#eee" stroke-width="4"/>
    <line x1="60" y1="20" x2="130" y2="20" stroke="#eee" stroke-width="4"/>
    <line x1="130" y1="20" x2="130" y2="45" stroke="#eee" stroke-width="4"/>

    <?php if ($erreurs >= 1): ?>
    <!-- Tête -->
    <circle cx="130" cy="60" r="15" stroke="#e94560" stroke-width="3" fill="none"/>
    <?php endif; ?>

    <?php if ($erreurs >= 2): ?>
    <!-- Corps -->
    <line x1="130" y1="75" x2="130" y2="145" stroke="#e94560" stroke-width="3"/>
    <?php endif; ?>

    <?php if ($erreurs >= 3): ?>
    <!-- Bras gauche -->
    <line x1="130" y1="90" x2="100" y2="120" stroke="#e94560" stroke-width="3"/>
    <?php endif; ?>

    <?php if ($erreurs >= 4): ?>
    <!-- Bras droit -->
    <line x1="130" y1="90" x2="160" y2="120" stroke="#e94560" stroke-width="3"/>
    <?php endif; ?>

    <?php if ($erreurs >= 5): ?>
    <!-- Jambe gauche -->
    <line x1="130" y1="145" x2="100" y2="190" stroke="#e94560" stroke-width="3"/>
    <?php endif; ?>

    <?php if ($erreurs >= 6): ?>
    <!-- Jambe droite -->
    <line x1="130" y1="145" x2="160" y2="190" stroke="#e94560" stroke-width="3"/>
    <?php endif; ?>
</svg>

<!-- Affichage du mot -->
<div class="mot">
    <?php
    for ($i = 0; $i < strlen($mot_a_deviner); $i++) {
        if (in_array(strtoupper($mot_a_deviner[$i]), $lettres_trouvees)) {
            echo strtoupper($mot_a_deviner[$i]) . ' ';
        } else {
            echo '_ ';
        }
    }
    ?>
</div>

<!-- Erreurs restantes -->
<p>❌ Erreurs : <?= $erreurs ?> / 6</p>

<!-- Lettres déjà utilisées -->
<div class="lettres-utilisees">
    Lettres essayées : <?= implode(', ', $lettres_trouvees) ?>
</div>

<!-- Messages de fin -->
<?php if ($gagne): ?>
    <p class="message gagné">🎉 Bravo, tu as trouvé le mot !</p>
<?php elseif ($perdu): ?>
    <p class="message perdu">💀 Perdu ! Le mot était : <strong><?= strtoupper($mot_a_deviner) ?></strong></p>
<?php endif; ?>

<!-- Formulaire -->
<?php if (!$gagne && !$perdu): ?>
<form method="post">
    <input type="text" name="lettre" maxlength="1" required autofocus>
    <button type="submit">Deviner</button>
</form>
<?php endif; ?>

<!-- Bouton nouvelle partie -->
<form method="post" action="">
    <input type="hidden" name="nouvelle_partie" value="1">
    <button class="nouvelle-partie" type="submit">🔄 Nouvelle partie</button>
</form>



</body>
</html>