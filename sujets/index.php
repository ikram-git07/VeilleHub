<?php
require_once '../database.php';


$erreur = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = $_POST['id'];

    try {
        $sqlDelete = "DELETE FROM sujets WHERE id = ?";
        $stmtDelete = $pdo->prepare($sqlDelete);
        $stmtDelete->execute([$id]);

        $success = "Sujet supprimé avec succès.";
        

    } catch (PDOException $e) {
        $erreur = "Ce sujet a deja ete presente : il ne peut pas etre supprime.";
    }
}


$sql = "SELECT s.id, s.titre, s.categorie, s.difficulte, f.nom
        FROM sujets s
        INNER JOIN formateurs f ON s.formateur_id = f.id";


$stmt = $pdo->query($sql);
$sujets = $stmt->fetchAll();
?>



<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sujets · VeilleHub</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<!-- Barre de navigation -->
<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="../index.php">Veille<span>Hub</span></a>
        <nav class="nav">
            <a href="../index.php">Statistiques</a>
            <a href="../sujets/index.php">Sujets</a>
            <a href="../apprenants/index.php">Apprenants</a>
            <a href="../presentations/index.php">Présentations</a>
        </nav>
    </div>
</header>
<main class="container">
<!-- Titre de la page -->
<div class="page-head">
    <div>
        <h1>Sujets de veille</h1>
        <p class="subtitle">Les sujets proposés par l'équipe pédagogique.</p>
    </div>
    <a class="btn" href="../sujets/create.php">+ Ajouter un sujet</a>
</div>
<?php if(!empty($success)): ?>
<!-- Message de succès -->
<div class="alert alert-success"><?= $success ?></div>
<?php endif; ?>
<?php if(!empty($erreur)): ?>
<!-- Message d'erreur -->
<div class="alert alert-error"><?= $erreur ?></div>
<?php endif; ?>
<!-- Tableau des sujets -->
<section class="card table-wrap">
    <table>
        <thead>
            <tr>
                <th>Titre</th>
                <th>Catégorie</th>
                <th>Difficulté</th>
                <th>Proposé par</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
          <?php foreach ($sujets as $sujet): ?>
        <tr>
            <td> <?= htmlspecialchars($sujet['titre']) ?></td>
            <td><span >
                <?= htmlspecialchars($sujet['categorie'])?>
          </span>
            </td>

            <td>
                <span >
                    <?= $sujet['difficulte'] ?>
                </span>
            </td>

            <td><?= $sujet['nom'] ?></td>

              <td class="actions">
                <a class="btn btn-light btn-sm"
                   href="../sujets/edit.php?id=<?= $sujet['id'] ?>">
                    Modifier
                </a>

                <form method="post" action="">
                    <input type="hidden" name="id"
                           value="<?= $sujet['id'] ?>">
                    <button class="btn btn-danger btn-sm" type="submit">
                        Supprimer
                    </button>
                </form>
          </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
