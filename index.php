<?php

require_once 'includes/init.php';
require_once 'config.php';
require_once 'includes/images.php';

$sql = "SELECT * FROM articles ORDER BY date_creation DESC";
$result = $conn->query($sql);

$page_title = 'Mon Blog';
require_once 'includes/header.php';
?>

<h1>MON BLOG</h1>

<div class="articles-grid">
    <?php while ($article = $result->fetch_assoc()): ?>
        <div class="card">
            <?php if (!empty($article['image'])): ?>
                <img src="<?= htmlspecialchars(article_image_url($article['image'])) ?>"
                     alt="<?= htmlspecialchars($article['titre']) ?>">
            <?php endif; ?>

            <div class="card-body">
                <h3><?= htmlspecialchars($article['titre']) ?></h3>
                <p><?= htmlspecialchars($article['date_creation']) ?></p>
                <p><?= htmlspecialchars(substr($article['contenu'], 0, 100)) ?>...</p>
                <a href="article.php?id=<?= (int) $article['id'] ?>">Lire l'article</a>
            </div>
        </div>
    <?php endwhile; ?>
</div>

<?php if (isset($_SESSION['admin'])): ?>
    <a href="create.php" class="btn btn-primary" style="margin-top:20px; display:inline-block;">
        Créer un article
    </a>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
