<?php
require_once '../database.php';
$sql = "SELECT  * FROM apprenants";
$stmt = $pdo->query($sql);
$apprenants = $stmt->fetchAll();
?>
     

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apprenants · VeilleHub</title>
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
        <h1>Apprenants</h1>
        <p class="subtitle">Les apprenants de la classe.</p>
    </div>
    <a class="btn" href="../apprenants/create.php">+ Ajouter un apprenant</a>
</div>

<!-- Message de succès -->
<div class="alert alert-success">L'apprenant a bien été enregistré.</div>

<!-- Tableau des apprenants -->
<section class="card table-wrap">
    <table>
        <thead>
            <tr>
                <th>Nom</th>
                <th>Email</th>
                <th>Classe</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
             <?php foreach ($apprenants as $apprenant): ?>
<tr>
    <td><?= htmlspecialchars($apprenant['nom']) ?></td>
    <td><?= htmlspecialchars($apprenant['email']) ?></td>
    <td><?= htmlspecialchars($apprenant['classe']) ?></td>
    <td class="actions">
        <a href="edit.php?id=<?= $apprenant['id'] ?>">
            Modifier
        </a>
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
