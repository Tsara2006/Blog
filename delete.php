<?php

require_once 'includes/init.php';
require_once 'includes/auth.php';
require_once 'includes/csrf.php';
require_once 'includes/images.php';
require 'config.php';

require_admin();

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: dashboard.php');
    exit();
}

$id = (int) $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM articles WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$article = $result->fetch_assoc();

if (!$article) {
    header('Location: dashboard.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    if (isset($_POST['confirmer'])) {
        delete_article_image($article['image']);

        $stmt2 = $conn->prepare("DELETE FROM articles WHERE id = ?");
        $stmt2->bind_param("i", $id);
        $stmt2->execute();

        header('Location: dashboard.php?message=supprime');
        exit();
    }
}

$page_title = 'Supprimer l\'article';
require_once 'includes/header.php';
?>

<h2>Confirmer la suppression</h2>

<p>Voulez-vous vraiment supprimer l'article :</p>
<p><strong><?= htmlspecialchars($article['titre']) ?></strong></p>

<form method="POST" action="delete.php?id=<?= $id ?>">
    <?= csrf_field() ?>
    <button type="submit" name="confirmer" class="btn btn-danger">
        Oui, supprimer
    </button>
    <a href="dashboard.php" class="btn btn-secondary">Annuler</a>
</form>

<?php require_once 'includes/footer.php'; ?>
