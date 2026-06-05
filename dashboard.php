<?php

require_once 'includes/init.php';
require_once 'includes/auth.php';
require 'config.php';

require_admin();

$sql = "SELECT * FROM articles ORDER BY date_creation DESC";
$result = $conn->query($sql);

$message = '';
if (isset($_GET['message'])) {
    $messages = [
        'modifie' => 'Article modifié avec succès.',
        'supprime' => 'Article supprimé avec succès.',
        'cree' => 'Article créé avec succès.',
    ];
    $message = $messages[$_GET['message']] ?? '';
}

$page_title = 'Dashboard Admin';
require_once 'includes/header.php';
?>

<h1>Dashboard Admin</h1>
<p>Bienvenue <?= htmlspecialchars($_SESSION['admin']) ?> !</p>

<?php if ($message): ?>
    <p class="succes"><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

<a href="create.php" class="btn btn-primary">+ Créer un article</a>
<a href="logout.php" class="btn btn-secondary">Se déconnecter</a>

<h2>Mes articles</h2>
<table class="dashboard-table">
    <tr>
        <th>Titre</th>
        <th>Auteur</th>
        <th>Date</th>
        <th>Actions</th>
    </tr>
    <?php while ($article = $result->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($article['titre']) ?></td>
            <td><?= htmlspecialchars($article['auteur']) ?></td>
            <td><?= htmlspecialchars($article['date_creation']) ?></td>
            <td>
                <a href="edit.php?id=<?= (int) $article['id'] ?>">Éditer</a> |
                <a href="delete.php?id=<?= (int) $article['id'] ?>">Supprimer</a>
            </td>
        </tr>
    <?php endwhile; ?>
</table>

<?php require_once 'includes/footer.php'; ?>
