<?php

require_once 'config.php';
require_once 'includes/images.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: index.php');
    exit();
}

$id = (int) $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM articles WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$article = $result->fetch_assoc();

if (!$article) {
    http_response_code(404);
    die('Article non trouvé.');
}

$page_title = $article['titre'];
require_once 'includes/header.php';
?>

<a href="index.php">← Retour</a>

<article class="article-detail">
    <h2><?= htmlspecialchars($article['titre']) ?></h2>
    <p class="meta">
        Par <?= htmlspecialchars($article['auteur']) ?> -
        <?= htmlspecialchars($article['date_creation']) ?>
    </p>

    <?php if (!empty($article['image'])): ?>
        <img src="<?= htmlspecialchars(article_image_url($article['image'])) ?>"
             alt="<?= htmlspecialchars($article['titre']) ?>">
    <?php endif; ?>

    <div class="contenu">
        <?= nl2br(htmlspecialchars($article['contenu'])) ?>
    </div>
</article>

<?php require_once 'includes/footer.php'; ?>
