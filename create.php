<?php

require_once 'includes/init.php';
require_once 'includes/auth.php';
require_once 'includes/csrf.php';
require_once 'includes/images.php';
include 'config.php';

require_admin();

$error = '';
$image_filename = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $titre = trim($_POST['titre'] ?? '');
    $contenu = trim($_POST['contenu'] ?? '');
    $auteur = trim($_POST['auteur'] ?? '');

    if ($titre === '' || $contenu === '' || $auteur === '') {
        $error = 'Tous les champs sont obligatoires.';
    } else {
        if (!empty($_FILES['image']['name'])) {
            $upload = store_uploaded_image($_FILES['image']);

            if (isset($upload['error'])) {
                $error = $upload['error'];
            } else {
                $image_filename = $upload['filename'];
            }
        }

        if ($error === '') {
            $stmt = $conn->prepare(
                "INSERT INTO articles (titre, contenu, auteur, image) VALUES (?, ?, ?, ?)"
            );
            $stmt->bind_param("ssss", $titre, $contenu, $auteur, $image_filename);
            $stmt->execute();

            header('Location: dashboard.php?message=cree');
            exit();
        }
    }
}

$page_title = 'Créer un article';
require_once 'includes/header.php';
?>

<h1>Créer un article</h1>

<?php if ($error): ?>
    <p class="erreur"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">
    <?= csrf_field() ?>

    <label for="titre">Titre</label>
    <input type="text" name="titre" id="titre" required>

    <label for="contenu">Contenu</label>
    <textarea name="contenu" id="contenu" rows="6" required></textarea>

    <label for="auteur">Auteur</label>
    <input type="text" name="auteur" id="auteur" required>

    <label for="image">Image</label>
    <input type="file" name="image" id="image" accept="image/*">

    <button type="submit" class="btn btn-primary">Créer l'article</button>
</form>

<a href="dashboard.php">← Retour</a>

<?php require_once 'includes/footer.php'; ?>
