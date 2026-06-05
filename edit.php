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
$erreur = '';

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

    $titre = trim($_POST['titre'] ?? '');
    $contenu = trim($_POST['contenu'] ?? '');
    $image = $article['image'];

    if ($titre === '' || $contenu === '') {
        $erreur = 'Le titre et le contenu sont obligatoires.';
    } else {
        if (!empty($_FILES['image']['name'])) {
            $upload = store_uploaded_image($_FILES['image']);

            if (isset($upload['error'])) {
                $erreur = $upload['error'];
            } else {
                delete_article_image($article['image']);
                $image = $upload['filename'];
            }
        }

        if ($erreur === '') {
            $stmt2 = $conn->prepare(
                "UPDATE articles SET titre = ?, contenu = ?, image = ? WHERE id = ?"
            );
            $stmt2->bind_param("sssi", $titre, $contenu, $image, $id);
            $stmt2->execute();

            header('Location: dashboard.php?message=modifie');
            exit();
        }
    }
}

$page_title = 'Modifier l\'article';
require_once 'includes/header.php';
?>

<h2>Modifier l'article</h2>

<?php if ($erreur): ?>
    <p class="erreur"><?= htmlspecialchars($erreur) ?></p>
<?php endif; ?>

<form method="POST" action="edit.php?id=<?= $id ?>" enctype="multipart/form-data">
    <?= csrf_field() ?>

    <label for="titre">Titre</label>
    <input type="text" name="titre" id="titre"
           value="<?= htmlspecialchars($article['titre']) ?>" required>

    <label for="contenu">Contenu</label>
    <textarea name="contenu" id="contenu" rows="8" required><?= htmlspecialchars($article['contenu']) ?></textarea>

    <?php if (!empty($article['image'])): ?>
        <p>Image actuelle :</p>
        <img src="<?= htmlspecialchars(article_image_url($article['image'])) ?>"
             alt="image actuelle" width="200">
    <?php endif; ?>

    <label for="image">Changer l'image (optionnel)</label>
    <input type="file" name="image" id="image" accept="image/*">

    <button type="submit" class="btn btn-primary">Enregistrer</button>
    <a href="dashboard.php" class="btn btn-secondary">Annuler</a>
</form>

<?php require_once 'includes/footer.php'; ?>
